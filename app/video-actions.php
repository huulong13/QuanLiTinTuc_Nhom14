<?php
require __DIR__.'/video-files.php';
const VIDEO_ACTIONS=['video_save','video_workflow','video_react','video_comment','video_moderate','video_view'];
function video_action(string $action): never {
    $id=(int)post('id');
    if ($action==='video_view') {
        if (!valid_video_play_ticket($id,post('play_ticket'))) stop(403,'Phiên phát không hợp lệ.');
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['views'=>record_video_view($id)],JSON_THROW_ON_ERROR); exit;
    }
    $user=require_user();$uid=(int)$user['id'];
    if ($action==='video_save') {
        require_user(STAFF);
        $title=bounded('title',5,180,'Tiêu đề');$description=bounded('description',8,5000,'Mô tả');
        $category=(int)post('category');$duration=post('duration');
        if ($duration!==''&&(!ctype_digit($duration)||(int)$duration<1||(int)$duration>86400)) fail('Thời lượng cần nhập bằng số giây, tối đa 24 giờ.');
        if(!row('SELECT id FROM video_categories WHERE id=?',[$category])) fail('Chọn chuyên mục video.');
        $source=post('source');if(!in_array($source,['upload','youtube'],true)) fail('Nguồn video chưa hợp lệ.');
        $existing=$id?video_row($id):null;
        if ($id&&(!$existing||!video_can_edit($user,$existing))) stop(403,'Bạn không có quyền sửa video.');
        $asset=null;$poster=null;$newUpload=null;$oldUpload=null;
        try {
            if ($source==='youtube') { if(post('embed_allowed')!=='1') fail('Xác nhận đã kiểm tra quyền nhúng.'); $asset=video_youtube_id(post('youtube_url')); }
            elseif (($_FILES['video_file']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE) {
                [$newUpload,$detected]=video_uploaded_asset();$asset=$newUpload;
                if ($duration===''&&$detected&&$detected<=86400) $duration=(string)$detected;
            }
            $poster=video_uploaded_poster();
            $cover=(int)post('thumbnail');
            if($cover&&!row('SELECT id FROM media WHERE id=?',[$cover])) fail('Ảnh thumbnail không tồn tại.');
            $id=atomic(function() use($id,$uid,$user,$title,$description,$category,$duration,$source,$asset,$poster,$cover,&$oldUpload) {
                $old=$id?video_lock($id,$user):null;
                if ($old&&!in_array($old['status'],['draft','pending'],true)) fail('Đưa video về bản nháp trước khi chỉnh sửa.');
                $selected=$asset??($old&&$old['source']==='upload'?$old['asset']:null);
                if(!$selected) fail('Chọn một tệp MP4 hoặc WebM.');
                $seconds=$duration!==''?(int)$duration:null;
                if($poster) {
                    $linked=row('SELECT linked_category_id FROM video_categories WHERE id=?',[$category]);
                    run('INSERT INTO media(path,title,category_id) VALUES(?,?,?)',[$poster,mb_substr('Thumbnail · '.$title,0,160),$linked['linked_category_id']??null]);
                    $cover=(int)db()->lastInsertId();
                }
                $status=post('intent')==='submit'?'pending':'draft';
                $fields=[$title,$description,$category,$cover?:null,$source,$selected,$seconds,$status];
                if($id) {
                    run('UPDATE videos SET title=?,description=?,category_id=?,thumbnail_id=?,source=?,asset=?,duration=?,status=? WHERE id=?',[...$fields,$id]);
                    if($old['source']==='upload'&&$old['asset']!==$selected) $oldUpload=$old['asset'];
                } else {
                    run('INSERT INTO videos(title,description,category_id,thumbnail_id,source,asset,duration,status,author_id) VALUES(?,?,?,?,?,?,?,?,?)',[...$fields,$uid]);
                    $id=(int)db()->lastInsertId();
                }
                if($status==='pending') video_event('cms','Video chờ duyệt: '.$title,'video_edit',$id);
                audit($uid,($status==='pending'?'Gửi duyệt video #':'Lưu nháp video #').$id);
                return $id;
            });
        } catch(Throwable $error) {
            if ($newUpload) @unlink(video_file_path($newUpload));
            if ($poster) @unlink(dirname(__DIR__).'/'.$poster);
            throw $error;
        }
        if($oldUpload) @unlink(video_file_path($oldUpload));
        notice('Đã lưu video.');redirect('video_edit',['id'=>$id]);
    }
    if ($action==='video_workflow') {
        require_user(STAFF);
        atomic(function() use($id,$user,$uid) {
            $video=video_lock($id,$user);$from=$video['status'];$to=post('decision');
            if (!has($user,MODERATORS) && !(($to==='trash'&&$from==='draft')||($to==='draft'&&in_array($from,['pending','trash'],true)))) stop(403,'Cần quyền biên tập.');
            if($to==='feature') {
                if($from!=='published') fail('Chỉ ghim video đã xuất bản.');
                run('UPDATE videos SET featured=NOT featured WHERE id=?',[$id]);
            } else {
                if(!in_array($to,['draft','trash','scheduled','published'],true)||($from==='trash'&&$to!=='draft')||
                  (in_array($to,['scheduled','published'],true)&&$from!=='pending')) fail('Không thể chuyển trạng thái video.');
                $date=null;
                if($to==='scheduled'){
                    $input=post('publish_at');$time=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$input);
                    if(!$time||$time->format('Y-m-d\TH:i')!==$input||$time->getTimestamp()<=time()) fail('Chọn thời điểm đăng trong tương lai.');
                    $date=$time->format('Y-m-d H:i:s');
                }
                if($to==='published') $date=date('Y-m-d H:i:s');
                run('UPDATE videos SET status=?,featured=0,publish_at=? WHERE id=?',[$to,$date,$id]);
                if(in_array($to,['scheduled','published'],true)) {
                    video_event('cms','Đã duyệt video: '.$video['title'],'video_edit',$id);
                    if($to==='published') {
                        $cat=row('SELECT linked_category_id FROM video_categories WHERE id=?',[$video['category_id']]);
                        video_event('reader','Video: '.$video['title'],'watch',$id,$cat['linked_category_id']?:null);
                        video_event('cms','Video đã xuất bản: '.$video['title'],'video_edit',$id);
                    }
                }
            }
            audit($uid,'Đổi trạng thái video #'.$id.' · '.(STATES[$to]??'Nổi bật'));
        });
        notice('Đã cập nhật trạng thái video.');redirect('video_edit',['id'=>$id]);
    }
    if ($action==='video_moderate') {
        require_user(MODERATORS);
        $status=post('status');if(!in_array($status,['visible','hidden'],true)) fail('Trạng thái không hợp lệ.');
        atomic(function()use($id,$status,$uid){
            if(!row('SELECT id FROM video_comments WHERE id=? FOR UPDATE',[$id])) fail('Không tìm thấy bình luận video.');
            run('UPDATE video_comments SET status=? WHERE id=?',[$status,$id]);audit($uid,'Kiểm duyệt bình luận video #'.$id);
        });
        notice('Đã cập nhật bình luận.');redirect('video_comments');
    }
    atomic(function()use($id,$action,$uid){
        if(!row("SELECT id FROM videos WHERE id=? AND status='published' FOR UPDATE",[$id])) fail('Video chưa công khai.');
        if($action==='video_react'){
            $kind=post('kind');if(!in_array($kind,['like','save'],true)) fail('Tương tác không hợp lệ.');
            if(post('enabled')==='1') run('INSERT IGNORE INTO video_reactions VALUES(?,?,?)',[$uid,$id,$kind]);
            else run('DELETE FROM video_reactions WHERE user_id=? AND video_id=? AND kind=?',[$uid,$id,$kind]);
        } else {
            $parent=(int)post('parent_id');
            if($parent&&!row("SELECT id FROM video_comments WHERE id=? AND video_id=? AND parent_id IS NULL AND status='visible'",[$parent,$id])) fail('Bình luận gốc không còn khả dụng.');
            run('INSERT INTO video_comments(video_id,user_id,parent_id,body) VALUES(?,?,?,?)',[$id,$uid,$parent?:null,bounded('body',2,1500,'Bình luận')]);
            video_event('cms','Bình luận video chờ duyệt','video_comments',$id);
            notice('Bình luận đang chờ duyệt.');
        }
    });
    redirect('watch',['id'=>$id]);
}
