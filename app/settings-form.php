<?php
$settings=settings();
$fields=config_fields();
$result=fn(string $key):string => $error ? post($key) : ($settings[$key]??'');
?>
<form method="post"><?= csrf() ?><input type="hidden" name="action" value="settings">
<div class="form-columns">
<section class="panel"><h2>Nhận diện và chân trang</h2>
<?php foreach(array_slice($fields,0,5,true) as $key=>[$label,$min,$max]): ?>
<label><?= e($label) ?><?php if($key==='footer_contact'): ?><textarea name="<?= e($key) ?>" maxlength="<?= $max ?>" rows="3"><?= e($result($key)) ?></textarea>
<?php else: ?><input name="<?= e($key) ?>" maxlength="<?= $max ?>" type="<?= $key==='contact_email'?'email':'text' ?>" <?= $min?'required':'' ?> value="<?= e($result($key)) ?>"><?php endif; ?></label>
<?php endforeach; ?>
<label>Logo từ thư viện<select name="logo_id"><option value="">Logo Mạch Tin mặc định</option>
<?php opts(all('SELECT id,title FROM media ORDER BY title,id'),(int)$result('logo_id'),'title'); ?></select></label></section>
<section class="panel"><h2>Mạng xã hội</h2><p class="meta">Để trống những kênh chưa có đường dẫn chính thức.</p>
<?php foreach(array_slice($fields,5,null,true) as $key=>[$label,$min,$max]): ?>
<label><?= e($label) ?><input name="<?= e($key) ?>" type="url" maxlength="<?= $max ?>" value="<?= e($result($key)) ?>"></label>
<?php endforeach; ?></section>
</div><section class="panel"><h2>Các vùng trên trang chủ</h2>
<p class="meta">Slideshow dùng năm bài đã xuất bản có lượt đọc cao nhất. Các mục dưới slideshow có thể bật hoặc tắt.</p>
<?php foreach(['show_latest'=>'Tin mới nhất','show_featured'=>'Bài do biên tập viên ghim','show_categories'=>'Các khối chuyên mục','show_banner'=>'Quảng cáo đang bật'] as $key=>$label): ?>
<label class="check"><input type="checkbox" name="<?= e($key) ?>" value="1" <?= ($error?post($key)==='1':enabled_section($key))?'checked':'' ?>><?= e($label) ?></label>
<?php endforeach; ?><button>Lưu cấu hình</button></section></form>
