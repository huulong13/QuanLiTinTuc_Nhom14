<?php
$where=['1=1'];$args=[];
if ($search!=='') {$where[]="(m.title LIKE ? ESCAPE '!' OR m.credit LIKE ? ESCAPE '!')";array_push($args,like_pattern($search),like_pattern($search));}
$archived=get('status')==='archived';
$where[]=($archived?'':'NOT ').'EXISTS(SELECT 1 FROM hidden_media h WHERE h.media_id=m.id)';
if ($category) {$where[]='m.category_id=?';$args[]=$category;}
$predicate=implode(' AND ',$where);
$total=count_of("SELECT COUNT(*) FROM media m WHERE $predicate",$args);
[$current,$last,$offset,$size]=page_data($total);
$items=all("SELECT m.*,c.name category FROM media m LEFT JOIN categories c ON c.id=m.category_id WHERE $predicate ORDER BY id DESC LIMIT $size OFFSET $offset",$args);
?>
<div class="actions"><a class="button secondary" href="<?= e(url('videos',['source'=>'upload'])) ?>">Thư viện video tải lên</a></div><div class="form-columns"><form class="panel" method="post" enctype="multipart/form-data"><?= csrf() ?><input type="hidden" name="action" value="upload"><h2>Tải ảnh lên</h2>
<label>Mô tả ảnh<input name="title" maxlength="160" required value="<?= e(post('title')) ?>"></label><label>Chuyên mục<select name="category"><option value="">Chưa phân loại</option><?php opts($categories,(int)post('category')); ?></select></label>
<label>Tệp ảnh<input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-upload required></label><img id="upload-preview" alt="Xem trước ảnh" hidden><p class="meta">JPEG, PNG hoặc WebP · tối đa 8 MB và 20 MP.</p><button>Tải lên</button></form>
<section class="panel"><h2>Tìm trong thư viện</h2><form method="get"><input type="hidden" name="page" value="media"><label>Tên, mã hoặc nguồn ảnh<input name="q" value="<?= e($search) ?>"></label><label>Chuyên mục<select name="category"><option value="">Tất cả</option><?php opts($categories,$category); ?></select></label><label>Trạng thái<select name="status"><option value="">Đang sử dụng</option><option value="archived" <?= $archived?'selected':'' ?>>Đã ẩn khỏi trình chọn</option></select></label><button>Tìm ảnh</button></form><p class="meta"><?= $total ?> ảnh phù hợp</p></section></div>
<div id="list-results" tabindex="-1" class="image-grid library"><?php foreach($items as $m): ?><article class="panel asset"><a href="<?= e($m['path']) ?>" target="_blank" rel="noopener"><img src="<?= e($m['path']) ?>" alt="<?= e($m['title']) ?>" loading="lazy"></a><strong><?= e($m['title']) ?></strong><small><?= e($m['category']??'Chưa phân loại') ?></small><?php if($m['credit']): ?><small><?= e($m['credit']) ?></small><?php endif; ?>
<?php if ($me['role']==='admin'): ?><details class="asset-edit"><summary>Thông tin ảnh</summary><form method="post"><?= csrf() ?>
<input type="hidden" name="action" value="media_update"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
<label>Tên ảnh<input name="title" value="<?= e($m['title']) ?>" maxlength="160" required></label>
<label>Chuyên mục<select name="category"><option value="">Chưa phân loại</option><?php opts($categories,(int)$m['category_id']); ?></select></label><button>Lưu</button></form>
<?= quick('media_archive',['id'=>$m['id'],'visible'=>$archived?1:0],$archived?'Khôi phục vào trình chọn':'Ẩn khỏi trình chọn','secondary') ?></details><?php endif; ?></article><?php endforeach; ?></div>
<?php if(!$items): ?><p class="empty">Chưa có ảnh phù hợp.</p><?php endif; pagination('media',$current,$last,['q'=>$search,'category'=>$category,'status'=>get('status')]); ?>
