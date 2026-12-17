<section class="narrow"><h1>Liên hệ tòa soạn</h1>
<?php if(preg_match('/^[a-f0-9]{64}$/D',get('receipt'))):
    $ticket=row('SELECT reply FROM contacts WHERE receipt=?',[hash('sha256',get('receipt'))]); ?>
<div class="panel"><?php if(!$ticket): ?><p>Không tìm thấy liên hệ.</p><?php else: ?><p>Lưu đường dẫn này để theo dõi phản hồi.</p><p><?= nl2br(e($ticket['reply']??'Tòa soạn đã tiếp nhận và đang xem xét.')) ?></p><?php endif; ?><a href="<?= e(url('contact')) ?>">Gửi liên hệ mới</a></div>
<?php else: ?><form class="panel" method="post"><?= csrf() ?><input type="hidden" name="action" value="contact">
<label>Họ tên<input required name="name" maxlength="100" value="<?= e(post('name')?:($user['name']??'')) ?>"></label>
<label>Email<input required name="email" type="email" maxlength="190" value="<?= e(post('email')?:($user['email']??'')) ?>"></label>
<label>Nội dung<textarea required name="message" rows="6" maxlength="2000"><?= e(post('message')) ?></textarea></label><button>Gửi liên hệ</button></form><?php endif; ?></section>
