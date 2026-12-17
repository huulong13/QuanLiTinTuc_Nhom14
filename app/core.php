<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Ho_Chi_Minh');
require __DIR__.'/site-config.php';
require __DIR__.'/pro-data.php';
require __DIR__.'/video-data.php';
require __DIR__.'/content-views.php';
require __DIR__.'/search.php';
$config = require dirname(__DIR__).'/config.local.php';
function db(): PDO {
    global $config;
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO($config['dsn'],$config['user'],$config['password'],[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false,
        ]);
        $pdo->exec("SET time_zone = '+07:00'");
    }
    return $pdo;
}
function run(string $sql,array $parameters=[]): PDOStatement {
    $query=db()->prepare($sql);
    $query->execute($parameters);
    return $query;
}
function all(string $sql,array $parameters=[]): array { return run($sql,$parameters)->fetchAll(); }
function row(string $sql,array $parameters=[]): ?array { return run($sql,$parameters)->fetch() ?: null; }
function count_of(string $sql,array $parameters=[]): int { return (int)run($sql,$parameters)->fetchColumn(); }
function atomic(callable $action): mixed {
    db()->beginTransaction();
    try { $result=$action(); db()->commit(); return $result; }
    catch (Throwable $error) { db()->rollBack(); throw $error; }
}
function e(mixed $value): string { return htmlspecialchars(normalize_text((string)$value),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function normalize_text(string $text): string {
    return class_exists(Normalizer::class) ? (Normalizer::normalize($text,Normalizer::FORM_C) ?: $text) : $text;
}
function input(array $source,string $key): string {
    return is_string($source[$key]??null) ? normalize_text(trim($source[$key])) : '';
}
function post(string $key): string { return input($_POST,$key); }
function get(string $key): string { return input($_GET,$key); }
function url(string $page='home',array $args=[]): string {
    global $config;
    if (empty($config['pretty_urls'])) return 'index.php'.($page==='home' && !$args ? '' : '?'.http_build_query(['page'=>$page]+$args));
    $id=static fn(string $key)=>isset($args[$key]) && ctype_digit((string)$args[$key]) ? (int)$args[$key] : null;
    $path=null;
    if ($page==='home') $path='/';
    elseif ($page==='article' && ($n=$id('id'))!==null) { $path='/id-'.$n; unset($args['id']); }
    elseif ($page==='watch' && ($n=$id('id'))!==null) { $path='/video/id-'.$n; unset($args['id']); }
    elseif ($page==='video') $path='/video';
    elseif ($page==='browse' && ($n=$id('category'))!==null) { $path='/chuyen-muc/id-'.$n; unset($args['category']); }
    elseif ($page==='browse') $path='/tim-kiem';
    elseif ($page==='admin') $path='/admin';
    elseif ($page==='login') $path='/dang-nhap';
    elseif ($page==='register') $path='/dang-ky';
    if ($path===null) return '/?'.http_build_query(['page'=>$page]+$args);
    return $path.($args ? '?'.http_build_query($args) : '');
}
function redirect(string $page='home',array $args=[],string $fragment=''): never {
    header('Location: '.url($page,$args).($fragment!==''?'#'.rawurlencode($fragment):''),true,303); exit;
}
function fail(string $message): never { throw new DomainException($message); }
function stop(int $code,string $message): never {
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');
    $heading=$code===404?'Không tìm thấy trang':'Không thể mở trang';
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($heading).' · Mạch Tin</title><link rel="stylesheet" href="assets/fonts/faces.css"><link rel="stylesheet" href="assets/site.css"><link rel="stylesheet" href="assets/upgrade.css"><link rel="stylesheet" href="assets/machtin3.css"><script src="assets/theme.js"></script><body class="newsroom error-page"><main class="shell"><div class="panel error-card"><span class="mark" aria-hidden="true"><i></i><i></i><i></i></span><p class="kicker">Mạch Tin · '.e($code).'</p><h1>'.e($heading).'</h1><p>'.e($message).'</p><div class="actions"><a class="button" href="index.php">Về trang nhất</a><a class="button secondary" href="index.php?page=browse">Tìm bài viết</a></div></div></main></body></html>';
    exit;
}
function notice(string $message): void { $_SESSION['notice']=$message; }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf(): string { return '<input type="hidden" name="csrf" value="'.e(token()).'">'; }
function remember_submission(string $action): ?string {
    if ($action!=='comment' && !($action==='save_post' && (int)post('id')===0)) return null;
    // Phiên PHP giữ khóa cho đến khi thao tác kết thúc, kể cả khi hai POST đến cùng lúc.
    $now=time();
    $recent=array_filter($_SESSION['recent_submissions']??[],fn($seen)=>$seen>$now-20);
    $form=$_POST;
    unset($form['csrf']);
    ksort($form);
    $key=hash('sha256',serialize($form));
    if (isset($recent[$key])) stop(409,'Nội dung này vừa được gửi. Hãy quay lại trang để kiểm tra.');
    $_SESSION['recent_submissions']=array_slice($recent,-49,null,true)+[$key=>$now];
    return $key;
}
function signed_in(): ?array {
    static $known=false,$user;
    if (!$known) {
        $known=true;
        if (isset($_SESSION['uid']) && time()-(int)($_SESSION['last_activity']??time())>=1800) {
            $_SESSION=[];
            session_regenerate_id(true);
            notice('Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        }
        if (isset($_SESSION['uid'])) {
            $user=row('SELECT u.id,u.name,u.email,u.role,u.revision,a.path avatar FROM users u LEFT JOIN user_avatars a ON a.user_id=u.id WHERE u.id=? AND u.active=1',[$_SESSION['uid']]);
            if (!$user || (int)$user['revision']!==(int)($_SESSION['rev']??-1)) {
                $user=null;
                $_SESSION=[];
                session_regenerate_id(true);
                notice('Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
            } else {
                $_SESSION['last_activity']=time();
            }
        }
    }
    return $user;
}
const STAFF=['author','editor','admin'];
const MODERATORS=['editor','admin'];
const ROLES=['reader'=>'Độc giả','author'=>'Tác giả','editor'=>'Biên tập viên','admin'=>'Quản trị viên'];
const STATES=['draft'=>'Bản nháp','pending'=>'Chờ duyệt','published'=>'Đã xuất bản','scheduled'=>'Hẹn đăng','trash'=>'Thùng rác'];
function has(?array $user,array $roles): bool { return $user && in_array($user['role'],$roles,true); }
function require_user(array $roles=[]): array {
    $user=signed_in();
    if (!$user) {
        $_SESSION['notice']??='Vui lòng đăng nhập để tiếp tục.';
        redirect('login');
    }
    if ($roles && !has($user,$roles)) stop(403,'Tài khoản không có quyền truy cập.');
    return $user;
}
function audit(int $user,string $message): void { run('INSERT INTO audit(user_id,message) VALUES(?,?)',[$user,$message]); }
function settings(): array {
    static $settings;
    return $settings ??= array_column(all('SELECT name,value FROM settings'),'value','name');
}
function bounded(string $key,int $min,int $max,string $label): string {
    $value=post($key);
    if (mb_strlen($value)<$min || mb_strlen($value)>$max) fail("$label cần từ $min đến $max ký tự.");
    return $value;
}
function email_input(): string {
    $email=mb_strtolower(post('email'));
    if (strlen($email)>190 || !filter_var($email,FILTER_VALIDATE_EMAIL)) fail('Email chưa hợp lệ.');
    return $email;
}
function password_input(): string {
    $password=is_string($_POST['password']??null)?$_POST['password']:'';
    if (strlen($password)<8 || strlen($password)>72 || $password!==($_POST['confirm']??null)) fail('Mật khẩu cần 8–72 byte và phải khớp ô xác nhận.');
    return $password;
}
function like_pattern(string $text): string { return '%'.strtr($text,['!'=>'!!','%'=>'!%','_'=>'!_']).'%'; }
function slug(string $text): string {
    $text=str_replace(['đ','Đ'],['d','D'],$text);
    $transliterated=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text);
    $base=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($transliterated?:'')),'-');
    return (substr($base,0,145) ?: 'bai-viet').'-'.bin2hex(random_bytes(4));
}
function stamp(?string $date): string { return $date ? date('d/m/Y · H:i',strtotime($date)) : ''; }
function clean_body(string $html): string {
    // In lại từng nút được phép, bỏ toàn bộ thuộc tính do trình duyệt gửi lên.
    $doc=new DOMDocument();
    @$doc->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>',LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);
    $render=function(DOMNode $node) use (&$render): string {
        if ($node instanceof DOMText) return e($node->nodeValue);
        if (!($node instanceof DOMElement)) return '';
        $tag=$node->tagName;
        if (in_array($tag,['script','style','svg','iframe','object','form'],true)) return '';
        $inside='';
        foreach($node->childNodes as $child) $inside.=$render($child);
        if ($tag==='br') return '<br>';
        if ($tag==='a') {
            $href=$node->getAttribute('href');
            return filter_var($href,FILTER_VALIDATE_URL) && parse_url($href,PHP_URL_SCHEME)==='https'
                ? '<a href="'.e($href).'" rel="noopener noreferrer">'.$inside.'</a>' : $inside;
        }
        if ($tag==='img') {
            $src=$node->getAttribute('src');
            if (!preg_match('~^assets/(?:photos/(?:cong-nghe|doi-song|hoc-tap)/\d+|uploads/[a-f0-9]{32})\.webp$~D',$src)) return '';
            return '<img src="'.e($src).'" alt="'.e(mb_substr($node->getAttribute('alt'),0,160)).'" loading="lazy">';
        }
        return in_array($tag,['p','h2','h3','strong','b','em','i','u','ul','ol','li','blockquote','table','thead','tbody','tr','td','th'],true)
            ? "<$tag>$inside</$tag>" : $inside;
    };
    return $render($doc->getElementsByTagName('body')->item(0) ?? $doc);
}
function issue_reset(string $email): ?string {
    $account=row('SELECT id FROM users WHERE email=? AND active=1',[$email]);
    if (!$account) return null;
    return atomic(function() use($account) {
        if (!row('SELECT id FROM users WHERE id=? AND active=1 FOR UPDATE',[$account['id']])) return null;
        $token=bin2hex(random_bytes(32));
        run('DELETE FROM resets WHERE user_id=?',[$account['id']]);
        run('INSERT INTO resets VALUES(?,?,NOW()+INTERVAL 30 MINUTE)',[hash('sha256',$token),$account['id']]);
        return $token;
    });
}
function selected_post(int $id): ?array {
    return row('SELECT p.*,c.name category,u.name author,a.path author_avatar,m.path image,m.title alt,m.credit
        FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.author_id
        LEFT JOIN user_avatars a ON a.user_id=u.id LEFT JOIN media m ON m.id=p.cover_id WHERE p.id=?',[$id]);
}
const COMMENT_MAX_DEPTH=4;
/** Trả về chuỗi tổ tiên của một bình luận, bắt đầu từ chính nó và đi lên gốc; rỗng nếu không hợp lệ. */
function comment_ancestors(int $commentId,int $postId): array {
    $chain=[];
    while ($commentId && count($chain)<20) {
        $node=row("SELECT id,parent_id FROM comments WHERE id=? AND post_id=? AND status='visible'",[$commentId,$postId]);
        if (!$node) return [];
        $chain[]=(int)$node['id'];
        $commentId=(int)$node['parent_id'];
    }
    // $chain[0] là bình luận được trả lời; phần tử cuối là bình luận gốc.
    // Độ sâu của bình luận được trả lời = count($chain). Khi đã chạm trần, gắn câu trả lời vào cha của nó.
    return $chain;
}
/** Thời gian tương đối kiểu báo điện tử: "5 phút trước", "Hôm qua 08:30". */
function time_ago(?string $date): string {
    if (!$date) return '';
    $time=strtotime($date); $diff=time()-$time;
    if ($diff<60) return 'Vừa xong';
    if ($diff<3600) return intdiv($diff,60).' phút trước';
    if ($diff<86400) return intdiv($diff,3600).' giờ trước';
    if (date('Y-m-d',$time)===date('Y-m-d',strtotime('-1 day'))) return 'Hôm qua '.date('H:i',$time);
    if ($diff<7*86400) return intdiv($diff,86400).' ngày trước';
    return date('d/m/Y',$time);
}
function vn_weekday(?int $time=null): string {
    return ['Chủ nhật','Thứ hai','Thứ ba','Thứ tư','Thứ năm','Thứ sáu','Thứ bảy'][(int)date('w',$time??time())];
}
function page_data(int $total,int $size=12): array {
    $last=max(1,(int)ceil($total/$size));
    $page=max(1,min($last,(int)get('p')));
    return [$page,$last,($page-1)*$size,$size];
}
