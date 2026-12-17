<?php
if ($page==='settings'): require __DIR__.'/settings-form.php';
elseif($page==='backups'): ?>
<section class="panel"><h2>Sao lưu từ CMS</h2><p>Bản sao SQL được lưu ngoài thư mục web. Xác thực lại mật khẩu quản trị trước khi tạo bản sao.</p>
<form method="post"><?= csrf() ?><input type="hidden" name="action" value="backup_database"><label>Mật khẩu quản trị<input type="password" name="current_password" autocomplete="current-password" maxlength="72" required></label><button>Tạo bản sao SQL</button></form></section>
<section class="panel"><h2>Phục hồi vào database thử nghiệm</h2><p>Sao lưu SQL ra ngoài thư mục web, kèm mã SHA-256. Phục hồi tạo một database mới để đối chiếu.</p><p>Chạy các lệnh bên dưới trong PowerShell 7 tại thư mục dự án. Lưu kèm <code>assets/uploads</code> nếu cần phục hồi ảnh người dùng tải lên.</p><pre>.\tools\backup.ps1 -BackupDirectory 'D:\MachTin-backup'
.\tools\backup.ps1 -RestoreFile 'D:\MachTin-backup\ten-ban-sao.sql'</pre></section>
<?php elseif(in_array($page,['categories','tags','banners'],true)):
$editing=(int)get('edit')?row("SELECT * FROM $page WHERE id=?",[(int)get('edit')]):null;
$value=$error?$_POST:($editing??[]);
if ($page==='banners' && $editing && !$error) $value['slot']=row('SELECT slot FROM pro_banner_slots WHERE banner_id=?',[$editing['id']])['slot']??'home';
$searchColumn=$page==='banners'?'title':'name';
$where=$search!==''?"WHERE $searchColumn LIKE ? ESCAPE '!'":'';
$args=$search!==''?[like_pattern($search)]:[];
[$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM $page $where",$args));
$items=all("SELECT * FROM $page $where ORDER BY id DESC LIMIT $size OFFSET $offset",$args);
$action=match($page){'categories'=>'category','tags'=>'tag',default=>'banner'};
?>
<div class="editor-grid"><section class="panel">
<form method="get" class="filters"><input type="hidden" name="page" value="<?= e($page) ?>"><label>Tìm theo tên<input name="q" value="<?= e($search) ?>"></label><button>Tìm</button></form>
<div id="list-results" tabindex="-1" class="table-wrap"><table><thead><tr><th>Tên</th><th>Chi tiết</th><th></th></tr></thead><tbody>
<?php $names=array_column($categories,'name','id'); foreach($items as $r): ?><tr><td><?= e($r[$searchColumn]) ?></td><td><?= e(match($page){'categories'=>($names[$r['parent_id']]??'Cấp một').($r['show_in_menu']?' · Trên menu':' · Ẩn trên menu'),'banners'=>$r['active']?'Đang hiển thị':'Đã tắt',default=>'#'.$r['id']}) ?></td>
<td><div class="actions"><a href="<?= e(url($page,['edit'=>$r['id']])) ?>">Sửa</a><?php if($page!=='banners') echo quick('taxonomy_delete',['type'=>$page,'id'=>$r['id']],'Xóa','danger','Xóa mục này nếu không còn được sử dụng?'); ?></div></td></tr><?php endforeach; ?></tbody></table></div>
<?php if(!$items): ?><p class="empty">Chưa có mục phù hợp.</p><?php endif; pagination($page,$current,$last,['q'=>$search,'edit'=>(int)get('edit')?:null]); ?></section>
<form class="panel" method="post"><?= csrf() ?><input type="hidden" name="action" value="<?= e($action) ?>"><input type="hidden" name="id" value="<?= (int)($editing['id']??0) ?>">
<h2><?= $editing?'Chỉnh sửa':'Thêm mới' ?></h2><label>Tên<input required name="<?= e($searchColumn) ?>" value="<?= e($value[$searchColumn]??'') ?>" maxlength="130"></label>
<?php if($page==='categories'): ?><label>Chuyên mục cha<select name="parent"><option value="">Cấp một</option><?php opts(array_values(array_filter($categories,fn($r)=>(int)$r['id']!==(int)($editing['id']??0))),(int)($value['parent']??$value['parent_id']??0)); ?></select></label>
<label class="check"><input type="checkbox" name="show_in_menu" value="1" <?= ($error?post('show_in_menu')==='1':($value['show_in_menu']??1))?'checked':'' ?>>Hiển thị trên menu</label>
<p class="meta">Ẩn danh mục cha cũng ẩn nhánh con trên menu.</p><?php endif; ?>
<?php if($page==='banners'): ?><label>Ảnh<select name="image" required><option value="">Chọn ảnh</option><?php opts(all('SELECT id,title FROM media ORDER BY id DESC'),(int)($value['image']??$value['image_id']??0),'title'); ?></select></label>
<label>Đường dẫn HTTPS<input required type="url" name="url" value="<?= e($value['url']??'') ?>"></label><label class="check"><input type="checkbox" name="active" value="1" <?= ($value['active']??1)?'checked':'' ?>>Hiển thị quảng cáo</label><label>Vị trí<select name="slot">
<?php foreach(['home'=>'Trang chủ','article'=>'Chi tiết bài','browse'=>'Danh sách và tìm kiếm'] as $key=>$label): ?>
<option value="<?= e($key) ?>" <?= ($value['slot']??'home')===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?>
</select></label><?php endif; ?>
<div class="actions"><button>Lưu</button><?php if($editing): ?><a href="<?= e(url($page)) ?>">Tạo mục mới</a><?php endif; ?></div></form></div>
<?php elseif(in_array($page,['users','comments','contacts','audit'],true)):
[$from,$baseWhere,$searchSql]=match($page){
'users'=>['users x','1=1',"(x.name LIKE ? ESCAPE '!' OR x.email LIKE ? ESCAPE '!')"],
'comments'=>['comments x JOIN users u ON u.id=x.user_id JOIN posts p ON p.id=x.post_id','1=1',"(x.body LIKE ? ESCAPE '!' OR p.title LIKE ? ESCAPE '!')"],
'contacts'=>['contacts x','1=1',"(x.name LIKE ? ESCAPE '!' OR x.email LIKE ? ESCAPE '!')"],
default=>['audit x LEFT JOIN users u ON u.id=x.user_id','1=1',"(x.message LIKE ? ESCAPE '!' OR u.name LIKE ? ESCAPE '!')"],
};
$args=[];
if($search!=='') {$baseWhere.=" AND $searchSql";$args=[like_pattern($search),like_pattern($search)];}
if($page==='comments'&&in_array($status,['pending','visible','hidden'],true)) {$baseWhere.=' AND x.status=?';$args[]=$status;}
if($page==='contacts'&&in_array($status,['waiting','replied'],true)) $baseWhere.=$status==='waiting'?' AND x.reply IS NULL':' AND x.reply IS NOT NULL';
if($page==='users'&&isset(ROLES[$status])) {$baseWhere.=' AND x.role=?';$args[]=$status;}
[$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM $from WHERE $baseWhere",$args));
$select=match($page){'comments'=>'x.*,u.name author,p.title','audit'=>'x.*,u.name author',default=>'x.*'};
$order=get('sort')==='old'?'ASC':'DESC';
$items=all("SELECT $select FROM $from WHERE $baseWhere ORDER BY x.id $order LIMIT $size OFFSET $offset",$args);
$filters=match($page){
 'users'=>ROLES,'comments'=>['pending'=>'Chờ duyệt','visible'=>'Đã hiển thị','hidden'=>'Đã ẩn'],
 'contacts'=>['waiting'=>'Chờ phản hồi','replied'=>'Đã phản hồi'],default=>[],
}; ?>
<form class="filters" method="get"><input type="hidden" name="page" value="<?= e($page) ?>"><label>Tìm kiếm<input name="q" value="<?= e($search) ?>"></label>
<?php if($filters): ?><label>Bộ lọc<select name="status"><option value="">Tất cả</option><?php foreach($filters as $key=>$label): ?><option value="<?= e($key) ?>" <?= $key===$status?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label><?php endif; ?>
<label>Sắp xếp<select name="sort"><option value="">Mới nhất</option><option value="old" <?= $order==='ASC'?'selected':'' ?>>Cũ nhất</option></select></label><button>Lọc</button></form>
<div id="list-results" tabindex="-1" class="panel table-wrap"><table><thead><tr><th><?= $page==='users'?'Tài khoản':'Nội dung' ?></th><th><?= $page==='audit'?'Người thực hiện':'Chi tiết' ?></th><th>Thời gian</th><?php if($page!=='audit'): ?><th>Thao tác</th><?php endif; ?></tr></thead><tbody>
<?php foreach($items as $r): ?><tr>
<?php if($page==='users'): ?><td><strong><?= e($r['name']) ?></strong><small><?= e($r['email']) ?></small></td><td><?= e(ROLES[$r['role']]) ?> · <?= $r['active']?'Đang hoạt động':'Đã khóa' ?></td>
<?php elseif($page==='comments'): ?><td><?= e($r['body']) ?><small><?= e($r['title']) ?></small></td><td><?= e($r['author']) ?> · <?= e($filters[$r['status']]) ?></td>
<?php elseif($page==='contacts'): ?><td><?= e($r['message']) ?></td><td><?= e($r['name']) ?><small><?= e($r['email']) ?></small></td>
<?php else: ?><td><?= e($r['message']) ?></td><td><?= e($r['author']??'Hệ thống') ?></td><?php endif; ?>
<td><?= e(stamp($r['created_at'])) ?></td>
<?php if($page!=='audit'): ?><td>
<?php if($page==='users' && (int)$r['id']!==(int)$me['id']): ?><form method="post" class="actions compact"><?= csrf() ?><input type="hidden" name="action" value="user"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<label>Vai trò<select name="role"><?php foreach(ROLES as $role=>$label): ?><option value="<?= e($role) ?>" <?= $r['role']===$role?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label><label class="check"><input type="checkbox" name="active" value="1" <?= $r['active']?'checked':'' ?>>Hoạt động</label><button>Lưu</button></form>
<details class="account-password-reset"><summary>Đặt lại mật khẩu</summary>
<form method="post"><?= csrf() ?>
<input type="hidden" name="action" value="admin_reset_password"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<p class="meta">Phiên đăng nhập hiện tại của tài khoản này sẽ hết hiệu lực.</p>
<label>Mật khẩu quản trị viên<input type="password" name="admin_password" autocomplete="current-password" maxlength="72" required></label>
<label>Mật khẩu mới cho người dùng<input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required></label>
<label>Xác nhận mật khẩu mới<input type="password" name="confirm" autocomplete="new-password" minlength="8" maxlength="72" required></label>
<button type="submit">Lưu mật khẩu mới</button>
</form></details>
<?php elseif($page==='users'): ?>Tài khoản hiện tại
<?php elseif($page==='comments'): ?><div class="actions"><?= quick('moderate',['id'=>$r['id'],'status'=>'visible'],'Duyệt') ?><?= quick('moderate',['id'=>$r['id'],'status'=>'hidden'],'Ẩn') ?></div>
<?php elseif($page==='contacts'): ?><form method="post"><?= csrf() ?><input type="hidden" name="action" value="contact_reply"><input type="hidden" name="id" value="<?= $r['id'] ?>"><label>Phản hồi<textarea name="reply" required maxlength="2000" rows="2"><?= e($r['reply']??'') ?></textarea></label><button>Lưu phản hồi</button></form><?php endif; ?>
</td><?php endif; ?></tr><?php endforeach; ?></tbody></table><?php if(!$items): ?><p class="empty">Chưa có dữ liệu phù hợp.</p><?php endif; ?></div>
<?php pagination($page,$current,$last,['q'=>$search,'status'=>$status,'sort'=>get('sort')]); endif; ?>
