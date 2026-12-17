<?php
function own_post(int $id,array $user): array {
    $item=row('SELECT * FROM posts WHERE id=? FOR UPDATE',[$id]);
    if (!$item) fail('Bài viết không tồn tại.');
    if (!has($user,MODERATORS) && (int)$item['author_id']!==(int)$user['id']) stop(403,'Chỉ tác giả hoặc biên tập viên được xử lý bài này.');
    return $item;
}
function editorial_action(string $action,array $user): never {
    $id=(int)post('id'); $uid=(int)$user['id'];
    if ($action==='save_post') {
        require_user(STAFF);
        $title=bounded('title',5,180,'Tiêu đề'); $summary=bounded('summary',10,400,'Tóm tắt');
        if (strlen(post('body'))>80000) fail('Nội dung quá dài.');
        $body=clean_body(post('body'));
        if (mb_strlen(trim(strip_tags($body)))<12) fail('Thêm nội dung bài viết.');
        $category=(int)post('category'); $cover=(int)post('cover');
        if (!row('SELECT id FROM categories WHERE id=?',[$category]) || ($cover && !row('SELECT id FROM media WHERE id=?',[$cover]))) fail('Chuyên mục hoặc ảnh chưa hợp lệ.');
        $status=post('intent')==='submit'?'pending':'draft';
        $tags=array_values(array_unique(array_slice(array_map('intval',(array)($_POST['tags']??[])),0,30)));
        $originId=$id;
        $id=atomic(function() use($id,$user,$title,$summary,$body,$category,$cover,$status,$tags,$uid,$originId) {
            $values=[$category,$cover?:null,$title,$summary,$body,$status];
            if ($id) {
                $old=own_post($id,$user);
                if (!in_array($old['status'],['draft','pending'],true)) fail('Đưa bài về bản nháp trước khi chỉnh sửa.');
                pro_backup_version($old,$uid);
                run('UPDATE posts SET category_id=?,cover_id=?,title=?,summary=?,body=?,status=? WHERE id=?',[...$values,$id]);
            } else {
                run('INSERT INTO posts(category_id,cover_id,title,summary,body,status,author_id,slug) VALUES(?,?,?,?,?,?,?,?)',[...$values,$uid,slug($title)]);
                $id=(int)db()->lastInsertId();
            }
            pro_replace_tags($id,$tags);
            if (post('enable_video_links')==='1') replace_article_videos($id,(array)($_POST['video_ids']??[]));
            run('DELETE FROM pro_autosaves WHERE user_id=? AND post_key=?',[$uid,$originId]);
            if ($status==='pending') pro_event('cms','Bài chờ duyệt: '.$title,'edit',$id);
            audit($uid,($status==='pending'?'Gửi duyệt bài #':'Lưu bản nháp #').$id);
            return $id;
        });
        notice('Đã lưu bài viết.'); redirect('edit',['id'=>$id]);
    }
    if ($action==='workflow') {
        require_user(STAFF);
        atomic(function() use($id,$user,$uid) {
            $item=own_post($id,$user); $decision=post('decision'); $state=$item['status'];
            $editor=has($user,MODERATORS);
            if (!$editor && !(($decision==='trash' && $state==='draft') || ($decision==='draft' && in_array($state,['pending','trash'],true)))) stop(403,'Thao tác cần quyền biên tập.');
            if ($decision==='feature') {
                if ($state!=='published') fail('Chỉ ghim được bài đã xuất bản.');
                run('UPDATE posts SET featured=NOT featured WHERE id=?',[$id]);
            } else {
                $date=null;
                if ($decision==='scheduled') {
                    $raw=post('publish_at'); $dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$raw);
                    if (!$dt || $dt->format('Y-m-d\TH:i')!==$raw || $dt->getTimestamp()<=time()) fail('Chọn thời điểm đăng trong tương lai.');
                    $date=$dt->format('Y-m-d H:i:s');
                }
                if (!in_array($decision,['published','scheduled','draft','trash'],true)
                    || (in_array($decision,['published','scheduled'],true) && $state!=='pending')
                    || ($state==='trash' && $decision!=='draft')) fail('Chuyển trạng thái không hợp lệ.');
                if ($decision==='published') $date=date('Y-m-d H:i:s');
                run('UPDATE posts SET status=?,publish_at=?,featured=0 WHERE id=?',[$decision,$date,$id]);
                if ($decision==='published') pro_publish_event($item);
            }
            audit($uid,'Cập nhật bài #'.$id.' · '.(STATES[$decision]??'Nổi bật'));
        });
        notice('Đã cập nhật bài.'); redirect('posts',['status'=>post('decision')==='trash'?'trash':'']);
    }
    if (in_array($action,['upload','avatar'],true)) {
        $avatar=$action==='avatar';
        if (!$avatar) require_user(STAFF);
        $title=$avatar?'':bounded('title',2,160,'Mô tả ảnh'); $category=(int)post('category');
        $f=$_FILES['image']??[];
        if (($f['error']??-1)!==UPLOAD_ERR_OK || $f['size']>8*1024*1024 || !is_uploaded_file($f['tmp_name'])) fail('Chọn ảnh tối đa 8 MB.');
        $dimension=@getimagesize($f['tmp_name']);
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!$dimension||$dimension['mime']!==$mime||$dimension[0]*$dimension[1]>20000000 || !in_array($mime,['image/jpeg','image/png','image/webp'],true)) fail('Ảnh phải là JPEG, PNG hoặc WebP hợp lệ, tối đa 20 MP.');
        $img=match($mime) {'image/jpeg'=>@imagecreatefromjpeg($f['tmp_name']),'image/png'=>@imagecreatefrompng($f['tmp_name']),default=>@imagecreatefromwebp($f['tmp_name'])};
        if (!$img) fail('Tệp ảnh không đọc được.');
        $ratio=min(1,($avatar?320:1600)/max($dimension[0],$dimension[1]));
        $converted=imagescale($img,max(1,(int)($dimension[0]*$ratio)),max(1,(int)($dimension[1]*$ratio)));
        $path='assets/uploads/'.bin2hex(random_bytes(16)).'.webp';
        $target=dirname(__DIR__).'/'.$path;
        if (!$converted || !imagewebp($converted,$target,85) || !is_file($target) || filesize($target)===0) fail('Không thể lưu ảnh.');
        try {
            atomic(function() use($path,$title,$category,$uid,$avatar) {
                if ($avatar) { run('INSERT INTO user_avatars VALUES(?,?) ON DUPLICATE KEY UPDATE path=?',[$uid,$path,$path]); return; }
                run('INSERT INTO media(path,title,category_id) VALUES(?,?,?)',[$path,$title,$category?:null]);
                audit($uid,'Tải ảnh: '.$title);
            });
        } catch(Throwable $ex) { @unlink($target); throw $ex; }
        if ($avatar) { notice('Đã cập nhật ảnh đại diện.'); redirect('profile'); }
        notice('Ảnh đã có trong thư viện.'); redirect('media');
    }
    if ($action==='moderate') {
        require_user(MODERATORS);
        $status=post('status');
        if (!in_array($status,['visible','hidden'],true)) fail('Trạng thái chưa hợp lệ.');
        atomic(function() use($id,$status,$uid) {
            if (!row('SELECT id FROM comments WHERE id=? FOR UPDATE',[$id])) fail('Không tìm thấy bình luận.');
            run('UPDATE comments SET status=? WHERE id=?',[$status,$id]); audit($uid,'Kiểm duyệt bình luận #'.$id);
        });
        notice('Đã cập nhật bình luận.'); redirect('comments');
    }
    require_user(['admin']);
    $successPage=atomic(function() use($action,$id,$uid) {
        switch($action) {
            case 'category':
                $name=bounded('name',2,90,'Tên chuyên mục'); $parent=(int)post('parent');
                $pairs=array_column(all('SELECT id,parent_id FROM categories ORDER BY id FOR UPDATE'),'parent_id','id');
                if ($parent&&!array_key_exists($parent,$pairs)) fail('Chuyên mục cha không tồn tại.');
                $seen=[$id=>true];
                for ($ancestor=$parent;$ancestor;$ancestor=(int)($pairs[$ancestor]??0)) {
                    if (isset($seen[$ancestor])) fail('Chuyên mục cha tạo vòng lặp.');
                    $seen[$ancestor]=true;
                }
                if ($id&&!array_key_exists($id,$pairs)) fail('Chuyên mục không còn tồn tại.');
                if (row('SELECT id FROM categories WHERE name=? AND id<>?',[$name,$id])) fail('Tên chuyên mục đã tồn tại.');
                $visible=post('show_in_menu')==='1'?1:0;
                if ($id) run('UPDATE categories SET name=?,parent_id=?,show_in_menu=? WHERE id=?',[$name,$parent?:null,$visible,$id]);
                else run('INSERT INTO categories(name,parent_id,show_in_menu) VALUES(?,?,?)',[$name,$parent?:null,$visible]);
                audit($uid,'Lưu chuyên mục: '.$name); return 'categories';
            case 'tag':
                $tag=bounded('name',2,70,'Tên thẻ');
                if ($id&&!row('SELECT id FROM tags WHERE id=? FOR UPDATE',[$id])) fail('Thẻ không còn tồn tại.');
                if (row('SELECT id FROM tags WHERE name=? AND id<>?',[$tag,$id])) fail('Tên thẻ đã tồn tại.');
                if ($id) run('UPDATE tags SET name=? WHERE id=?',[$tag,$id]); else run('INSERT INTO tags(name) VALUES(?)',[$tag]);
                audit($uid,'Lưu thẻ: '.$tag); return 'tags';
            case 'taxonomy_delete':
                $table=post('type'); if (!in_array($table,['categories','tags'],true)) fail('Dữ liệu không hợp lệ.');
                if (!row("SELECT id FROM $table WHERE id=? FOR UPDATE",[$id])) fail('Mục này không còn tồn tại.');
                if ($table==='categories' && (
                    row('SELECT id FROM categories WHERE parent_id=? LIMIT 1',[$id]) ||
                    row('SELECT id FROM posts WHERE category_id=? LIMIT 1',[$id]) ||
                    row('SELECT id FROM media WHERE category_id=? LIMIT 1',[$id]) ||
                    row('SELECT id FROM video_categories WHERE linked_category_id=? LIMIT 1',[$id]) ||
                    row('SELECT user_id FROM pro_follows WHERE category_id=? LIMIT 1',[$id])
                )) fail('Chuyên mục đang được sử dụng. Hãy chuyển dữ liệu liên quan trước khi xóa.');
                // Khóa ngoại chỉ xóa liên kết của thẻ, không xóa bài viết.
                run("DELETE FROM $table WHERE id=?",[$id]); audit($uid,"Xóa $table #$id"); return $table;
            case 'admin_reset_password':
                if (!$id || $id===$uid) fail('Đổi mật khẩu của chính bạn trong trang Hồ sơ.');
                $current=is_string($_POST['admin_password']??null)?$_POST['admin_password']:'';
                $admin=row("SELECT password FROM users WHERE id=? AND role='admin' AND active=1",[$uid]);
                if (!$admin || strlen($current)>72 || !password_verify($current,$admin['password'])) {
                    fail('Mật khẩu xác nhận của quản trị viên chưa đúng.');
                }
                $hash=password_hash(password_input(),PASSWORD_DEFAULT);
                if (!run('UPDATE users SET password=?,revision=revision+1 WHERE id=?',[$hash,$id])->rowCount()) {
                    fail('Tài khoản không còn tồn tại.');
                }
                run('DELETE FROM resets WHERE user_id=?',[$id]);
                audit($uid,'Đặt lại mật khẩu tài khoản #'.$id);
                return 'users';
            case 'user':
                $role=post('role'); $active=post('active')==='1'?1:0;
                if ($id===$uid || !isset(ROLES[$role])) fail('Không thể thay đổi quyền hoặc khóa tài khoản đang thao tác.');
                if (!row('SELECT id FROM users WHERE id=? FOR UPDATE',[$id])) fail('Tài khoản không còn tồn tại.');
                run('UPDATE users SET role=?,active=?,revision=revision+1 WHERE id=?',[$role,$active,$id]);
                audit($uid,"Đổi quyền hoặc trạng thái tài khoản #$id"); return 'users';
            case 'banner':
                $title=bounded('title',2,130,'Tên banner'); $image=(int)post('image'); $url=bounded('url',8,600,'Đường dẫn');
                if (!filter_var($url,FILTER_VALIDATE_URL)||parse_url($url,PHP_URL_SCHEME)!=='https') fail('Banner cần dùng liên kết HTTPS.');
                $values=[$title,$image,$url,post('active')==='1'?1:0];
                $slot=post('slot') ?: 'home';
                if (!in_array($slot,['home','article','browse'],true)) fail('Vị trí quảng cáo chưa hợp lệ.');
                if ($id) {
                    if (!row('SELECT id FROM banners WHERE id=?',[$id])) fail('Banner không tồn tại.');
                    run('UPDATE banners SET title=?,image_id=?,url=?,active=? WHERE id=?',[...$values,$id]);
                } else {
                    run('INSERT INTO banners(title,image_id,url,active) VALUES(?,?,?,?)',$values);
                    $id=(int)db()->lastInsertId();
                }
                run('INSERT INTO pro_banner_slots VALUES(?,?) ON DUPLICATE KEY UPDATE slot=?',[$id,$slot,$slot]);
                audit($uid,'Lưu banner: '.$title); return 'banners';
            case 'settings':
                store_site_settings($uid); return 'settings';
            case 'media_update':
                if (!row('SELECT id FROM media WHERE id=? FOR UPDATE',[$id])) fail('Không tìm thấy ảnh.');
                $category=(int)post('category');
                if ($category && !row('SELECT id FROM categories WHERE id=?',[$category])) fail('Chuyên mục không tồn tại.');
                run('UPDATE media SET title=?,category_id=? WHERE id=?',[bounded('title',2,160,'Tên ảnh'),$category?:null,$id]);
                audit($uid,'Cập nhật ảnh #'.$id); return 'media';
            case 'media_archive':
                if (!row('SELECT id FROM media WHERE id=? FOR UPDATE',[$id])) fail('Không tìm thấy ảnh.');
                if (post('visible')==='1') run('DELETE FROM hidden_media WHERE media_id=?',[$id]);
                else run('INSERT IGNORE INTO hidden_media VALUES(?)',[$id]);
                audit($uid,(post('visible')==='1'?'Khôi phục ảnh #':'Ẩn khỏi trình chọn ảnh #').$id); return 'media';
            case 'contact_reply':
                $reply=bounded('reply',2,2000,'Phản hồi');
                if (!row('SELECT id FROM contacts WHERE id=? FOR UPDATE',[$id])) fail('Liên hệ không tồn tại.');
                run('UPDATE contacts SET reply=? WHERE id=?',[$reply,$id]); audit($uid,"Phản hồi liên hệ #$id"); return 'contacts';
            default: stop(400,'Thao tác không được hỗ trợ.');
        }
    });
    notice('Đã cập nhật dữ liệu.'); redirect($successPage);
}
