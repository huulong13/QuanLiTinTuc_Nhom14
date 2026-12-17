<?php
const PRO_ACTIONS=['clear_history','follow','newsletter','flag','mark_notices','review_flag','autosave','restore_version','backup_database'];
function pro_action(string $action): never {
    $user=require_user(); $uid=(int)$user['id']; $id=(int)post('id');
    if ($action==='clear_history') {
        if ($id>0) run('DELETE FROM pro_reading WHERE user_id=? AND post_id=?',[$uid,$id]);
        else run('DELETE FROM pro_reading WHERE user_id=?',[$uid]);
        notice('Đã xóa lịch sử đọc đã chọn.'); redirect('history');
    }
    if ($action==='follow') {
        if (!row('SELECT id FROM categories WHERE id=?',[$id])) fail('Chuyên mục không tồn tại.');
        if(post('enabled')==='1') run('INSERT IGNORE INTO pro_follows(user_id,category_id) VALUES(?,?)',[$uid,$id]);
        else run('DELETE FROM pro_follows WHERE user_id=? AND category_id=?',[$uid,$id]);
        notice(post('enabled')==='1'?'Đã theo dõi chuyên mục.':'Đã bỏ theo dõi chuyên mục.');
        if (post('return_page')==='following') redirect('following');
        redirect('browse',['category'=>$id]);
    }
    if ($action==='newsletter') {
        if (post('enabled')==='1') run('INSERT IGNORE INTO pro_newsletter(user_id) VALUES(?)',[$uid]);
        else run('DELETE FROM pro_newsletter WHERE user_id=?',[$uid]);
        notice(post('enabled')==='1'?'Đã đăng ký nhận bản tin.':'Đã hủy đăng ký nhận bản tin.');
        redirect('newsletter');
    }
    if ($action==='flag') {
        $kind=post('kind');
        $item=match($kind){
          'article'=>row("SELECT id FROM posts WHERE id=? AND status='published'",[$id]),
          'comment'=>row("SELECT p.id FROM comments c JOIN posts p ON p.id=c.post_id WHERE c.id=? AND c.status='visible' AND p.status='published'",[$id]),
          default=>null,
        };
        if (!$item) fail('Nội dung không còn công khai.');
        atomic(function() use($uid,$id,$kind,$item) {
            $changed=run('INSERT IGNORE INTO pro_flags(user_id,kind,target_id,reason) VALUES(?,?,?,?)',[$uid,$kind,$id,bounded('reason',5,500,'Lý do')])->rowCount();
            if ($changed) pro_event('cms','Báo cáo vi phạm mới','flags',(int)$item['id']);
        });
        notice('Đã ghi nhận báo cáo của bạn.'); redirect('article',['id'=>$item['id']]);
    }
    if ($action==='mark_notices') {
        $cms=post('channel')==='cms';
        if ($cms) require_user(MODERATORS);
        [$where,$args]=pro_event_query($user,$cms);
        $filter=$id>0?' AND n.id=?':'';
        if ($id>0) $args[]=$id;
        run('INSERT IGNORE INTO pro_event_reads(user_id,event_id) SELECT ?,n.id FROM '.pro_event_source()." WHERE ($where) AND r.event_id IS NULL$filter",[$uid,$uid,...$args]);
        redirect($cms?'cms_notices':'notices');
    }
    if ($action==='review_flag') {
        require_user(MODERATORS);
        atomic(function() use($id,$uid) {
            $flag=row('SELECT * FROM pro_flags WHERE id=? FOR UPDATE',[$id]);
            if (!$flag) fail('Không tìm thấy báo cáo.');
            if (post('decision')==='hide_comment') {
                if ($flag['kind']!=='comment') fail('Chỉ áp dụng cho báo cáo bình luận.');
                run("UPDATE comments SET status='hidden' WHERE id=?",[$flag['target_id']]);
            } elseif (post('decision')!=='close') fail('Thao tác không hợp lệ.');
            run("UPDATE pro_flags SET state='closed' WHERE id=?",[$id]);
            audit($uid,'Xử lý báo cáo #'.$id);
        });
        notice('Đã xử lý báo cáo.'); redirect('flags');
    }
    if ($action==='autosave') {
        require_user(STAFF);
        $body=post('body');
        if (strlen($body)>80000) fail('Bản tự lưu vượt giới hạn.');
        $data=[
          'title'=>mb_substr(post('title'),0,180),'summary'=>mb_substr(post('summary'),0,400),
          'body'=>clean_body($body),'category'=>(int)post('category'),'cover'=>(int)post('cover'),
          'tags'=>array_slice(array_unique(array_map('intval',(array)($_POST['tags']??[]))),0,30),
          'videos'=>array_slice(array_unique(array_map('intval',(array)($_POST['video_ids']??[]))),0,12),
        ];
        atomic(function() use($id,$user,$uid,$data) {
            if ($id && !in_array(own_post($id,$user)['status'],['draft','pending'],true)) fail('Bài đã chuyển sang trạng thái không thể tự lưu.');
            run('INSERT INTO pro_autosaves(user_id,post_key,snapshot) VALUES(?,?,?) ON DUPLICATE KEY UPDATE snapshot=?,saved_at=NOW()',
                [$uid,max(0,$id),$json=json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),$json]);
        });
        header('Content-Type: application/json; charset=UTF-8'); echo '{"saved":true}'; exit;
    }
    if ($action==='restore_version') {
        require_user(STAFF);
        atomic(function() use($id,$user,$uid) {
            $item=own_post($id,$user);
            if (!in_array($item['status'],['draft','pending'],true)) fail('Đưa bài về bản nháp trước khi khôi phục.');
            $version=row('SELECT snapshot FROM pro_versions WHERE id=? AND post_id=?',[(int)post('version'),$id]);
            if (!$version) fail('Không tìm thấy phiên bản.');
            $data=json_decode($version['snapshot'],true,512,JSON_THROW_ON_ERROR);
            if (!row('SELECT id FROM categories WHERE id=?',[$data['category_id']])) fail('Chuyên mục của phiên bản đã bị xóa.');
            $cover=$data['cover_id'] && row('SELECT id FROM media WHERE id=?',[$data['cover_id']]) ? $data['cover_id'] : null;
            $tags=array_map('intval',array_column(all('SELECT id FROM tags'),'id'));
            pro_backup_version($item,$uid);
            run("UPDATE posts SET title=?,summary=?,body=?,category_id=?,cover_id=?,status='draft' WHERE id=?",
                [$data['title'],$data['summary'],clean_body($data['body']),$data['category_id'],$cover,$id]);
            pro_replace_tags($id,array_intersect($data['tags'],$tags));
            if (isset($data['videos'])) replace_article_videos($id,array_intersect($data['videos'],array_column(all("SELECT id FROM videos WHERE status='published'"),'id')));
            run('DELETE FROM pro_autosaves WHERE user_id=? AND post_key=?',[$uid,$id]);
            audit($uid,'Khôi phục phiên bản bài #'.$id);
        });
        notice('Đã khôi phục phiên bản thành bản nháp.'); redirect('edit',['id'=>$id]);
    }
    require_user(['admin']);
    pro_reauth($user);
    require __DIR__.'/pro-backup.php';
    $filename=pro_export_backup($uid);
    notice('Đã sao lưu ngoài web root: '.$filename); redirect('backups');
}
