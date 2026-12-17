<?php if($page==='profile'): ?>
<h1>Hồ sơ của tôi</h1>
<section class="panel reader-preferences"><h2>Tùy chọn đọc trên thiết bị này</h2><?= theme_picker() ?><label>Cỡ chữ bài viết<select data-reader-preference><?php foreach([-1=>'Nhỏ',0=>'Mặc định',1=>'Lớn',2=>'Rất lớn',3=>'Lớn hơn',4=>'Lớn nhất'] as $step=>$label): ?><option value="<?= $step ?>"><?= e($label) ?></option><?php endforeach; ?></select></label></section>
<div class="form-columns">
<form method="post" class="panel"><?= csrf() ?><input type="hidden" name="action" value="profile"><h2>Thông tin tài khoản</h2><?php if (!empty($user['avatar'])): ?><img class="account-avatar" src="<?= e($user['avatar']) ?>" alt="Ảnh đại diện hiện tại" width="30" height="30"><?php endif; ?><label>Họ tên<input name="name" value="<?= e($error?post('name'):$user['name']) ?>" maxlength="100" required></label><p><?= e($user['email']) ?> · <?= e(ROLES[$user['role']]) ?></p><button>Lưu hồ sơ</button></form>
<form method="post" class="panel"><?= csrf() ?><input type="hidden" name="action" value="password"><h2>Đổi mật khẩu</h2><label>Mật khẩu hiện tại<input name="current" type="password" autocomplete="current-password" required></label><label>Mật khẩu mới<input name="password" type="password" autocomplete="new-password" required minlength="8"></label><label>Nhập lại mật khẩu<input name="confirm" type="password" autocomplete="new-password" required minlength="8"></label><button>Cập nhật mật khẩu</button></form><form class="panel" method="post" enctype="multipart/form-data">
<?= csrf() ?><input type="hidden" name="action" value="avatar"><h2>Ảnh đại diện</h2>
<label>Chọn ảnh<input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></label>
<button>Cập nhật ảnh đại diện</button></form></div>
<?php else: ?>
<div class="account">
<div class="account-intro"><span class="mark" aria-hidden="true"><i></i><i></i><i></i></span><h1><?= e($pages[$page]) ?></h1><p>Đọc, lưu và thảo luận về những chủ đề bạn quan tâm.</p></div>
<form method="post" class="panel"><?= csrf() ?><input type="hidden" name="action" value="<?= e($page) ?>">
<?php if($page==='register'): ?><label>Họ tên<input name="name" maxlength="100" autocomplete="name" required value="<?= e(post('name')) ?>"></label><?php endif; ?>
<?php if($page!=='reset'): ?><label>Email<input name="email" type="email" maxlength="190" autocomplete="email" required value="<?= e(post('email')) ?>"></label><?php else: ?><input type="hidden" name="token" value="<?= e(get('token')?:post('token')) ?>"><?php endif; ?>
<?php if($page!=='forgot'): ?><label>Mật khẩu<input name="password" type="password" maxlength="72" autocomplete="<?= $page==='login'?'current-password':'new-password' ?>" required></label><?php endif; ?>
<?php if(in_array($page,['reset','register'],true)): ?><label>Nhập lại mật khẩu<input name="confirm" type="password" maxlength="72" autocomplete="new-password" required></label><?php endif; ?>
<button><?= e($page==='forgot'?'Yêu cầu đặt lại mật khẩu':$pages[$page]) ?></button>
<?php if($page==='login'): ?><p><a href="<?= e(url('forgot')) ?>">Quên mật khẩu?</a> · <a href="<?= e(url('register')) ?>">Tạo tài khoản</a></p><?php else: ?><p><a href="<?= e(url('login')) ?>">Về trang đăng nhập</a></p><?php endif; ?>
</form></div><?php endif; ?>
