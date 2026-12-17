<?php
if(PHP_SAPI!=='cli') exit;
require dirname(__DIR__).'/app/core.php';
try {
    $total=0;
    do { $count=publish_due(); $total+=$count; } while ($count===50 && $total<500);
    $total+=publish_due_videos();
    run('DELETE FROM post_readers WHERE seen_at < NOW()-INTERVAL 2 DAY LIMIT 1000');
    run('DELETE FROM video_readers WHERE seen_at < NOW()-INTERVAL 2 DAY LIMIT 1000');
    run('DELETE FROM pro_login_limits WHERE since<NOW()-INTERVAL 1 DAY LIMIT 1000');
    if ($total) echo date('c')." Da xuat ban $total bai.\n";
} catch (Throwable $error) {
    fwrite(STDERR,date('c').' '.$error->getMessage().PHP_EOL);
    exit(1);
}
