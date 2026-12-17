<?php
require __DIR__.'/editorial.php';
require __DIR__.'/pro-actions.php';
require __DIR__.'/video-actions.php';
function act(string $action,string $page): never {
    if (in_array($action,VIDEO_ACTIONS,true)) video_action($action);
    if (in_array($action,PRO_ACTIONS,true)) pro_action($action);
    if ($action==='login') {
        if (($_SESSION['locked_until']??0)>time()) fail('Vui lòng thử lại sau một phút.');
        $email=email_input(); $buckets=pro_auth_buckets($email);
        pro_login_check($buckets);
        $user=row('SELECT * FROM users WHERE email=? AND active=1',[$email]);
        $password=$_POST['password']??null;
        if (!$user || !is_string($password) || strlen($password)>72 || !password_verify($password,$user['password'])) {
            pro_login_failure($buckets);
            $_SESSION['attempts']=($_SESSION['attempts']??0)+1;
            if ($_SESSION['attempts']>=5) { $_SESSION['locked_until']=time()+60; $_SESSION['attempts']=0; }
            fail('Email hoặc mật khẩu chưa đúng.');
        }
        session_regenerate_id(true);
        run('DELETE FROM pro_login_limits WHERE bucket=?',[$buckets[1]]);
        $_SESSION=['uid'=>$user['id'],'rev'=>$user['revision'],'last_activity'=>time()];
        redirect(has($user,STAFF)?'admin':'home');
    }
    if ($action==='register') {
        run('INSERT INTO users(name,email,password) VALUES(?,?,?)',[bounded('name',2,100,'Họ tên'),email_input(),password_hash(password_input(),PASSWORD_DEFAULT)]);
        notice('Tài khoản đã sẵn sàng.'); redirect('login');
    }
    if ($action==='logout') {
        $_SESSION=[]; session_regenerate_id(true); redirect();
    }
    if ($action==='forgot') {
        $email=email_input();
        if (($_SESSION['recovery']??0)>time()-60) fail('Vui lòng chờ một phút trước khi gửi lại.');
        $_SESSION['recovery']=time();
        $origin=getenv('MACHTIN_RESET_URL')?:'';
        if (filter_var($origin,FILTER_VALIDATE_URL) && parse_url($origin,PHP_URL_SCHEME)==='https') {
            if ($code=issue_reset($email)) mail($email,'Mach Tin password reset',rtrim($origin,'/').'/'.url('reset',['token'=>$code]));
        }
        notice('Nếu email hợp lệ và nút gửi thư đã được cấu hình, hệ thống sẽ gửi liên kết đặt lại. Với bản localhost, liên hệ quản trị viên.'); redirect('forgot');
    }
    if ($action==='reset') {
        $code=post('token');
        if (!preg_match('/^[a-f0-9]{64}$/D',$code)) fail('Liên kết đã hết hạn hoặc không hợp lệ.');
        $hash=hash('sha256',$code); $new=password_hash(password_input(),PASSWORD_DEFAULT);
        $reset=row('SELECT user_id FROM resets WHERE token_hash=?',[$hash]);
        if (!$reset) fail('Liên kết đã hết hạn hoặc không hợp lệ.');
        atomic(function() use($new,$hash,$reset) {
            if (!row('SELECT id FROM users WHERE id=? AND active=1 FOR UPDATE',[$reset['user_id']])
                || !row('SELECT user_id FROM resets WHERE token_hash=? AND expires>NOW() FOR UPDATE',[$hash])) fail('Liên kết đã hết hạn hoặc không hợp lệ.');
            run('UPDATE users SET password=?,revision=revision+1 WHERE id=?',[$new,$reset['user_id']]);
            run('DELETE FROM resets WHERE user_id=?',[$reset['user_id']]);
        });
        $_SESSION=[]; session_regenerate_id(true); notice('Đã đặt lại mật khẩu.'); redirect('login');
    }
    if ($action==='contact') {
        if (($_SESSION['contact']??0)>time()-20) fail('Vui lòng đợi trước khi gửi lại.');
        $receipt=bin2hex(random_bytes(32));
        run('INSERT INTO contacts(name,email,message,receipt) VALUES(?,?,?,?)',[
            bounded('name',2,100,'Họ tên'),email_input(),bounded('message',10,2000,'Nội dung'),hash('sha256',$receipt)]);
        $_SESSION['contact']=time(); redirect('contact',['receipt'=>$receipt]);
    }
    $user=require_user();
    if ($action==='profile') {
        run('UPDATE users SET name=? WHERE id=?',[bounded('name',2,100,'Họ tên'),$user['id']]);
        notice('Đã lưu hồ sơ.'); redirect('profile');
    }
    if ($action==='password') {
        $current=$_POST['current']??null;
        $saved=row('SELECT password FROM users WHERE id=?',[$user['id']]);
        if (!is_string($current)||!password_verify($current,$saved['password'])) fail('Mật khẩu hiện tại chưa đúng.');
        if (!run('UPDATE users SET password=?,revision=revision+1 WHERE id=? AND revision=?',[password_hash(password_input(),PASSWORD_DEFAULT),$user['id'],$user['revision']])->rowCount()) fail('Phiên đã thay đổi, vui lòng đăng nhập lại.');
        $_SESSION['rev']=$user['revision']+1; session_regenerate_id(true); notice('Đã đổi mật khẩu.'); redirect('profile');
    }
    if (in_array($action,['react','comment'],true)) {
        $id=(int)post('id');
        atomic(function() use($id,$user,$action) {
            if (!row("SELECT id FROM posts WHERE id=? AND status='published' FOR UPDATE",[$id])) fail('Bài viết chưa công khai.');
            if ($action==='react') {
                $kind=post('kind');
                if (!in_array($kind,['like','save'],true)) fail('Tương tác không hợp lệ.');
                $args=[$user['id'],$id,$kind];
                if (post('enabled')==='1') run('INSERT IGNORE INTO reactions VALUES(?,?,?)',$args);
                else run('DELETE FROM reactions WHERE user_id=? AND post_id=? AND kind=?',$args);
            } else {
                $parent=(int)post('parent_id');
                if ($parent) {
                    // Bình luận phân cấp: trả lời được ở mọi tầng, nhưng cây chỉ sâu tối đa COMMENT_MAX_DEPTH tầng.
                    $chain=comment_ancestors($parent,$id);
                    if (!$chain) fail('Bình luận gốc không còn khả dụng.');
                    if (count($chain)>=COMMENT_MAX_DEPTH) $parent=$chain[count($chain)-(COMMENT_MAX_DEPTH-1)];
                }
                run('INSERT INTO comments(post_id,user_id,parent_id,body) VALUES(?,?,?,?)',[$id,$user['id'],$parent?:null,bounded('body',2,1500,'Bình luận')]);
                pro_event('cms','Bình luận mới chờ duyệt','comments',$id);
                notice('Bình luận đang chờ duyệt.');
            }
        });
        if ($action==='react') {
            $_SESSION['reaction_notice']=match ([post('kind'),post('enabled')==='1']) {
                ['like',true]=>'Đã yêu thích bài viết.', ['like',false]=>'Đã bỏ yêu thích.',
                ['save',true]=>'Đã lưu bài viết.', default=>'Đã bỏ lưu bài viết.',
            };
        }
        redirect('article',['id'=>$id],$action==='react'?'article-engagement':'article-comments');
    }
    editorial_action($action,$user);
}
