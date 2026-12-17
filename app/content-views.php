<?php
// Tài khoản giữ cùng định danh qua các phiên. Khách dùng mã ngẫu nhiên của trình duyệt.
function content_viewer_key(): string {
    if ($user=signed_in()) return hash('sha256','member:'.$user['id']);
    $cookie=$_COOKIE['MACHTIN_VIEWER']??null;
    if (is_string($cookie)&&preg_match('/^[a-f0-9]{32}$/D',$cookie)) {
        return hash('sha256','guest:'.$cookie);
    }
    $viewer=$_SESSION['video_viewer']??=bin2hex(random_bytes(16));
    $options=session_get_cookie_params();
    setcookie('MACHTIN_VIEWER',$viewer,[
        'expires'=>time()+86400,'path'=>$options['path'],'secure'=>$options['secure'],
        'httponly'=>true,'samesite'=>'Lax',
    ]);
    return hash('sha256','guest:'.$viewer);
}
function record_content_view(string $kind,int $id): ?int {
    [$content,$readers,$daily,$foreignKey]=match($kind) {
        'post'=>['posts','post_readers','daily_views','post_id'],
        'video'=>['videos','video_readers','video_daily_views','video_id'],
    };
    $viewer=content_viewer_key();
    return atomic(function() use($content,$readers,$daily,$foreignKey,$id,$viewer): ?int {
        // Khóa cùng bản ghi nội dung để hai yêu cầu đồng thời không cộng trùng.
        $item=row("SELECT views FROM $content WHERE id=? AND status='published' FOR UPDATE",[$id]);
        if (!$item) return null;
        $recent=row("SELECT 1 FROM $readers WHERE $foreignKey=? AND viewer=? AND seen_at>NOW()-INTERVAL 30 MINUTE",[$id,$viewer]);
        if ($recent) return (int)$item['views'];

        run("INSERT INTO $readers ($foreignKey,viewer,seen_at) VALUES(?,?,NOW()) ON DUPLICATE KEY UPDATE seen_at=NOW()",[$id,$viewer]);
        run("UPDATE $content SET views=views+1, updated_at=updated_at WHERE id=?",[$id]);
        run("INSERT INTO $daily (day,$foreignKey,total) VALUES(CURRENT_DATE,?,1) ON DUPLICATE KEY UPDATE total=total+1",[$id]);
        return (int)$item['views']+1;
    });
}

