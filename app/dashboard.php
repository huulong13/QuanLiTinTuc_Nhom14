<?php if($page==='admin'):
$params=$editor?[]:[$me['id']]; $scope=$editor?'1=1':'author_id=?';
$metrics=[
    'Bài viết'=>count_of("SELECT COUNT(*) FROM posts WHERE $scope AND status<>'trash'",$params),
    'Chờ duyệt'=>count_of("SELECT COUNT(*) FROM posts WHERE $scope AND status='pending'",$params),
    'Lượt đọc'=>count_of("SELECT COALESCE(SUM(views),0) FROM posts WHERE $scope",$params),
];
if ($editor) { $metrics['Video công khai']=count_of("SELECT COUNT(*) FROM videos WHERE status='published'"); $metrics['Lượt xem video']=count_of('SELECT COALESCE(SUM(views),0) FROM videos'); $metrics['Bình luận chờ duyệt']=count_of("SELECT COUNT(*) FROM comments WHERE status='pending'"); $metrics['Tài khoản']=count_of('SELECT COUNT(*) FROM users'); }
?>
<div class="metrics"><?php foreach($metrics as $label=>$value): ?><div class="metric"><small><?= e($label) ?></small><strong><?= number_format($value) ?></strong></div><?php endforeach; ?></div>
<?php
  $shortcuts=['edit'=>'Soạn bài','posts'=>'Danh sách bài','videos'=>'Video','media'=>'Thư viện ảnh'];
  if ($editor) $shortcuts+=['reports'=>'Báo cáo','calendar'=>'Lịch xuất bản'];
  $readingScope=$editor?'1=1':'p.author_id=?';
  $top=all("SELECT p.id,p.title,p.views FROM posts p WHERE ($readingScope) AND p.status='published' ORDER BY p.views DESC,p.id DESC LIMIT 5",$params);
  $pending=all("SELECT p.id,p.title FROM posts p WHERE ($readingScope) AND p.status='pending' ORDER BY p.updated_at DESC,p.id DESC LIMIT 5",$params);
?>
<nav class="cms-quick" aria-label="Lối tắt"><?php foreach($shortcuts as $key=>$label): ?><a class="button secondary" href="<?= e(url($key)) ?>"><?= e($label) ?></a><?php endforeach; ?></nav>
<div class="dashboard-columns">
<?php foreach([['Bài đọc nhiều',$top],['Bài chờ duyệt',$pending]] as [$label,$entries]): ?>
<section class="panel"><h2><?= e($label) ?></h2>
<?php if(!$entries): ?><p class="empty">Chưa có bài viết.</p><?php else: ?><ol class="dashboard-stories">
<?php foreach($entries as $entry): ?><li><a href="<?= e(url('edit',['id'=>$entry['id']])) ?>"><?= e($entry['title']) ?></a><?php if(isset($entry['views'])): ?><small><?= number_format($entry['views']) ?> lượt đọc</small><?php endif; ?></li><?php endforeach; ?>
</ol><?php endif; ?></section>
<?php endforeach; ?></div>
<?php endif; ?>
<?php if($page==='admin'):
  $updates=all("SELECT id,title,status,updated_at FROM posts WHERE $scope ORDER BY updated_at DESC,id DESC LIMIT 8",$params); ?>
<section class="panel"><div class="section-head"><h2>Bài cập nhật gần đây</h2><a href="<?= e(url('posts')) ?>">Quản lý bài viết →</a></div><div class="table-wrap"><table><thead><tr><th>Tiêu đề</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead><tbody><?php foreach($updates as $p): ?><tr><td><a href="<?= e(url('edit',['id'=>$p['id']])) ?>"><?= e($p['title']) ?></a></td><td><span class="pill <?= e($p['status']) ?>"><?= e(STATES[$p['status']]) ?></span></td><td><?= e(stamp($p['updated_at'])) ?></td></tr><?php endforeach; ?></tbody></table></div><?php if(!$updates): ?><p class="empty">Chưa có bài viết.</p><?php endif; ?></section>
<?php endif; ?>
