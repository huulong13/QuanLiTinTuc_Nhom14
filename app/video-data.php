<?php
function video_can_edit(?array $user,array $video): bool {
    return has($user,STAFF) && (has($user,MODERATORS)||(int)$video['author_id']===(int)$user['id']);
}
function video_row(int $id): ?array {
    return row('SELECT v.*, c.name category,c.linked_category_id,u.name author,m.path thumbnail,m.credit FROM videos v
        JOIN video_categories c ON c.id=v.category_id JOIN users u ON u.id=v.author_id
        LEFT JOIN media m ON m.id=v.thumbnail_id WHERE v.id=?',[$id]);
}
function video_lock(int $id,array $user): array {
    $video=row('SELECT * FROM videos WHERE id=? FOR UPDATE',[$id]);
    if (!$video) fail('Không tìm thấy video.');
    if (!video_can_edit($user,$video)) stop(403,'Bạn không có quyền sửa video của người khác.');
    return $video;
}
function public_videos(string $where='1=1',array $args=[],string $order='v.publish_at DESC',string $limit='12'): array {
    return all("SELECT v.*,c.name category,m.path thumbnail FROM videos v JOIN video_categories c ON c.id=v.category_id
      LEFT JOIN media m ON m.id=v.thumbnail_id WHERE v.status='published' AND ($where) ORDER BY $order,v.id DESC LIMIT $limit",$args);
}
function video_duration(?int $seconds): string {
    if (!$seconds) return '—';
    return $seconds>=3600?sprintf('%d:%02d:%02d',intdiv($seconds,3600),intdiv($seconds%3600,60),$seconds%60):sprintf('%d:%02d',intdiv($seconds,60),$seconds%60);
}
function video_poster(array $item): ?string {
    if (!empty($item['thumbnail'])) return $item['thumbnail'];
    return $item['source']==='youtube'?'https://i.ytimg.com/vi/'.$item['asset'].'/hqdefault.jpg':null;
}
function video_event(string $channel,string $title,string $destination,int $id,?int $category=null): void {
    run('INSERT INTO pro_events(channel,title,destination,video_id,category_id) VALUES(?,?,?,?,?)',[$channel,mb_substr($title,0,230),$destination,$id,$category]);
}
function publish_due_videos(): int {
    return run("UPDATE videos SET status='published' WHERE status='scheduled' AND publish_at<=NOW() ORDER BY publish_at,id LIMIT 50")->rowCount();
}
function article_video_ids(int $post): array {
    return array_map('intval',array_column(all('SELECT video_id FROM article_videos WHERE post_id=? ORDER BY video_id',[$post]),'video_id'));
}
function replace_article_videos(int $post,array $chosen): void {
    $chosen=array_values(array_unique(array_filter(array_map('intval',array_slice($chosen,0,12)),fn($id)=>$id>0)));
    $current=article_video_ids($post);
    foreach (array_diff($current,$chosen) as $id) run('DELETE FROM article_videos WHERE post_id=? AND video_id=?',[$post,$id]);
    foreach (array_diff($chosen,$current) as $id) {
        if (!row("SELECT id FROM videos WHERE id=? AND status='published'",[$id])) fail('Chỉ chèn video đang công khai.');
        run('INSERT INTO article_videos VALUES(?,?)',[$post,$id]);
    }
}
function video_play_ticket(int $id): string {
    $secret=$_SESSION['video_play_secret']??=bin2hex(random_bytes(32));
    $issued=time();
    return $issued.'.'.hash_hmac('sha256',$id.':'.$issued,$secret);
}
function valid_video_play_ticket(int $id,string $ticket): bool {
    $secret=$_SESSION['video_play_secret']??null;
    if (!$secret||!preg_match('/^(\d{1,12})\.([a-f0-9]{64})$/D',$ticket,$parts)) return false;
    $age=time()-(int)$parts[1];
    return $age>=1 && $age<=21600 && hash_equals(hash_hmac('sha256',$id.':'.$parts[1],$secret),$parts[2]);
}
function record_video_view(int $id): int {
    return record_content_view('video',$id)??stop(404,'Video không còn công khai.');
}
