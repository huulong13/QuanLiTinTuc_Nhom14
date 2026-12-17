<?php
function pro_event(string $channel,string $title,string $page,?int $post=null,?int $category=null): void {
    run('INSERT INTO pro_events(channel,title,destination,post_id,category_id) VALUES(?,?,?,?,?)',[$channel,mb_substr($title,0,230),$page,$post,$category]);
}
function pro_publish_event(array $item): void {
    pro_event('reader',$item['title'],'article',(int)$item['id'],(int)$item['category_id']);
}
function publish_due(): int {
    if (!row("SELECT id FROM posts WHERE status='scheduled' AND publish_at<=NOW() LIMIT 1")) return 0;
    // Khóa từng lô đến hạn để CLI và yêu cầu web có thể chạy đồng thời.
    return atomic(function() {
        $items=all("SELECT id,category_id,title FROM posts WHERE status='scheduled' AND publish_at<=NOW() ORDER BY publish_at,id LIMIT 50 FOR UPDATE");
        foreach ($items as $item) {
            run("UPDATE posts SET status='published' WHERE id=?",[$item['id']]);
            // Trigger của schema phát thông báo cho bài hẹn giờ.
        }
        return count($items);
    });
}
function pro_event_query(array $user,bool $cms): array {
    if ($cms) {
        $where="n.channel='cms'";
        if ($user['role']!=='admin') $where.=" AND n.destination<>'newsletter'";
        return [$where,[]];
    }
    return ["n.channel='reader' AND (p.status='published' OR v.status='published') AND EXISTS(
        SELECT 1 FROM pro_follows f WHERE f.user_id=? AND f.category_id=n.category_id AND f.followed_at<=n.created_at
    )",[$user['id']]];
}
function pro_event_source(): string {
    return 'pro_events n LEFT JOIN posts p ON p.id=n.post_id LEFT JOIN videos v ON v.id=n.video_id LEFT JOIN pro_event_reads r ON r.event_id=n.id AND r.user_id=?';
}
function pro_unread(array $user,bool $cms): int {
    [$where,$args]=pro_event_query($user,$cms);
    return count_of('SELECT COUNT(*) FROM '.pro_event_source()." WHERE ($where) AND r.event_id IS NULL",[$user['id'],...$args]);
}
function pro_rank(): array {
    return public_posts(order:'p.views DESC,p.publish_at DESC',limit:'10');
}
function pro_banner(string $slot): ?array {
    return row("SELECT b.title,b.url,m.path FROM banners b JOIN media m ON m.id=b.image_id
        LEFT JOIN pro_banner_slots s ON s.banner_id=b.id WHERE b.active=1 AND COALESCE(s.slot,'home')=? ORDER BY b.id DESC LIMIT 1",[$slot]);
}
function pro_backup_version(array $item,int $user): void {
    $fields=array_intersect_key($item,array_flip(['title','summary','body','category_id','cover_id']));
    $fields['videos']=article_video_ids((int)$item['id']);
    $fields['tags']=array_map('intval',array_column(all('SELECT tag_id FROM post_tags WHERE post_id=? ORDER BY tag_id',[$item['id']]),'tag_id'));
    run('INSERT INTO pro_versions(post_id,user_id,snapshot) VALUES(?,?,?)',[$item['id'],$user,json_encode($fields,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)]);
}
function pro_replace_tags(int $id,array $tags): void {
    run('DELETE FROM post_tags WHERE post_id=?',[$id]);
    foreach ($tags as $tag) if ($tag>0) run('INSERT INTO post_tags VALUES(?,?)',[$id,$tag]);
}
function pro_auth_buckets(string $email): array {
    return [hash('sha256','ip:'.($_SERVER['REMOTE_ADDR']??'local')),hash('sha256','email:'.$email)];
}
function pro_login_check(array $buckets): void {
    $count=count_of('SELECT COUNT(*) FROM pro_login_limits WHERE since>NOW()-INTERVAL 15 MINUTE AND ((bucket=? AND failures>=18) OR (bucket=? AND failures>=6))',$buckets);
    if($count) fail('Đăng nhập tạm bị giới hạn. Vui lòng thử lại sau 15 phút.');
}
function pro_login_failure(array $buckets): void {
    foreach ($buckets as $bucket) {
        run('INSERT INTO pro_login_limits (bucket,failures) VALUES(?,1)
            ON DUPLICATE KEY UPDATE failures=IF(since<=NOW()-INTERVAL 15 MINUTE,1,failures+1),since=IF(since<=NOW()-INTERVAL 15 MINUTE,NOW(),since)',[$bucket]);
    }
}
function pro_reauth(array $user): void {
    $password=$_POST['current_password']??null;
    $hash=row('SELECT password FROM users WHERE id=? AND active=1',[$user['id']])['password']??'';
    if (!is_string($password)||strlen($password)>72||!password_verify($password,$hash)) fail('Mật khẩu xác thực chưa đúng.');
}
function pro_csv(array $headers,array $records,string $filename): never {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    $out=fopen('php://output','wb'); fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,$headers,',','"','');
    foreach ($records as $record) {
        $cells=array_map(fn($value)=>is_string($value)&&preg_match('/^\s*[=+\-@]|^[\t\r\n]/u',$value)?"'".$value:$value,$record);
        fputcsv($out,$cells,',','"','');
    }
    exit;
}
