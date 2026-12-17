<?php
declare(strict_types=1);
require __DIR__.'/app/core.php';
require __DIR__.'/app/actions.php';
require __DIR__.'/app/views.php';
require __DIR__.'/app/pro-reader.php';
require __DIR__.'/app/video-views.php';
ini_set('display_errors','0');
ini_set('session.use_strict_mode','1');
ini_set('session.gc_maxlifetime','1800');
session_name('MACHTIN_SESSION');
session_set_cookie_params(['path'=>$config['cookie_path']??'/Do-an-4-New/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);
session_start();
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
header('Content-Type: text/html; charset=UTF-8');
$page=get('page') ?: 'home';
if ($page==='browse' && get('category')!=='' && !row('SELECT id FROM categories WHERE id=?',[(int)get('category')])) stop(404,'Không tìm thấy chuyên mục.');
$embedPage=in_array($page,['watch','article','video_edit'],true);
$videoScripts=$embedPage?' https://www.youtube.com https://s.ytimg.com':'';
$videoFrames=$embedPage?"https://www.youtube.com https://www.youtube-nocookie.com":"'none'";
// TinyMCE dựng giao diện bằng thuộc tính style nội tuyến: chỉ trang soạn bài được nới style-src và ảnh data:.
$editorStyles=$page==='edit'?" 'unsafe-inline'":'';
$editorImages=$page==='edit'?' data:':'';
header("Content-Security-Policy: default-src 'self'; img-src 'self' blob:$editorImages https://i.ytimg.com; media-src 'self' blob:; style-src 'self'$editorStyles; script-src 'self'$videoScripts; frame-src $videoFrames; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
$error='';
try {
    if ($page==='suggest' && $_SERVER['REQUEST_METHOD']==='GET') {
        $query=mb_substr(get('q'),0,100);
        $items=[];
        if(mb_strlen($query)>=2 && search_tokens($query)) {
            foreach(searched_posts('1=1',[],$query,'relevance',8,0) as $result) {
                $items[]=['id'=>$result['id'],'title'=>$result['title'],'route'=>'article'];
            }
            $remaining=8-count($items);
            if($remaining) {
                $pattern=like_pattern(str_replace('đ','d',mb_strtolower($query)));
                $videos=all("SELECT id,title,'watch' AS route FROM videos WHERE status='published' AND ".
                    search_fold_sql('title')." LIKE ? ESCAPE '!' ORDER BY publish_at DESC,id DESC LIMIT $remaining",[$pattern]);
                array_push($items,...$videos);
            }
        }
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($items,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($page==='media_picker') {
        require_user(STAFF);
        $query=mb_substr(get('q'),0,100);
        $pattern=like_pattern($query);
        $photos=all("SELECT m.id,m.title,m.path,c.name category FROM media m LEFT JOIN categories c ON c.id=m.category_id
            WHERE NOT EXISTS(SELECT 1 FROM hidden_media h WHERE h.media_id=m.id) AND (m.title LIKE ? ESCAPE '!' OR m.credit LIKE ? ESCAPE '!' OR c.name LIKE ? ESCAPE '!')
            ORDER BY m.id DESC LIMIT 60",[$pattern,$pattern,$pattern]);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($photos,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
        exit;
    }
    publish_due();
    publish_due_videos();
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (!$_POST && (int)($_SERVER['CONTENT_LENGTH']??0)>0 && str_starts_with($_SERVER['CONTENT_TYPE']??'','multipart/form-data')) {
            stop(413,'Tệp hoặc biểu mẫu vượt giới hạn tải lên của máy chủ.');
        }
        $action=post('action');
        if (!in_array($action,['login','register','forgot','reset','contact','video_view'],true)) require_user();
        if (!hash_equals(token(),post('csrf'))) stop(403,'Hãy tải lại trang rồi gửi biểu mẫu.');
        $fingerprint=remember_submission($action);
        try { act($action,$page); }
        catch (DomainException $ex) {
            if ($fingerprint!==null) unset($_SESSION['recent_submissions'][$fingerprint]);
            $error=$ex->getMessage(); http_response_code(422);
        }
        catch (PDOException $ex) {
            if ($fingerprint!==null) unset($_SESSION['recent_submissions'][$fingerprint]);
            if ($ex->getCode()!=='23000') throw $ex;
            $error='Dữ liệu đã tồn tại hoặc vẫn đang được sử dụng.'; http_response_code(422);
        }
    }
    if (in_array($page,['video','watch','saved_videos'],true)) {
        require __DIR__.'/app/video-public.php';
    } elseif (in_array($page,['videos','video_edit','video_comments','video_stats'],true)) {
        require __DIR__.'/app/video-cms.php';
        video_cms($page,require_user(STAFF),$error);
    } elseif (in_array($page,['admin','posts','edit','media','categories','tags','users','comments','banners','settings','audit','reports','contacts','backups','calendar','cms_notices','flags','subscribers','versions'],true)) {
        require __DIR__.'/app/cms.php';
    } else {
        require __DIR__.'/app/public.php';
    }
} catch (Throwable $ex) {
    error_log((string)$ex);
    stop(500,'Trang tạm thời chưa xử lý được yêu cầu.');
}
