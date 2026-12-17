<?php
$user=signed_in();
if($page==='watch'){
    $item=video_row((int)get('id'));
    if(!$item||$item['status']!=='published') stop(404,'Không tìm thấy video công khai.');
    begin_page($item['title'],$page,$user,$error);
    require __DIR__.'/watch.php';
    end_page();return;
}
if($page==='saved_videos') $user=require_user();
$q=mb_substr(get('q'),0,100);$category=(int)get('category');$sort=get('sort');
$where=[];$args=[];
if($page==='saved_videos') {$where[]="EXISTS(SELECT 1 FROM video_reactions r WHERE r.video_id=v.id AND r.user_id=? AND r.kind='save')";$args[]=$user['id'];}
if($q!=='') {$where[]="(v.title LIKE ? ESCAPE '!' OR v.description LIKE ? ESCAPE '!')";array_push($args,like_pattern($q),like_pattern($q));}
if($category) {$where[]='v.category_id=?';$args[]=$category;}
$predicate=$where?implode(' AND ',$where):'1=1';
$total=count_of("SELECT COUNT(*) FROM videos v WHERE v.status='published' AND ($predicate)",$args);
[$current,$last,$offset,$size]=page_data($total);
$videos=public_videos($predicate,$args,$sort==='popular'?'v.views DESC,v.publish_at DESC':'v.publish_at DESC',"$size OFFSET $offset");
$title=$page==='saved_videos'?'Video đã lưu':'Video';
begin_page($title,$page,$user,$error);
?>
<div class="edition home-intro"><div><span class="kicker">MẠCH TIN</span><h1><?= e($title) ?></h1></div></div>
<?php if($user): ?><div class="actions"><a href="<?= e(url($page==='saved_videos'?'video':'saved_videos')) ?>"><?= $page==='saved_videos'?'Tất cả video':'Video đã lưu' ?></a></div><?php endif; ?>
<form method="get" class="filters"><input type="hidden" name="page" value="<?= e($page) ?>">
<label>Tìm video<input name="q" value="<?= e($q) ?>" maxlength="100"></label>
<label>Chuyên mục<select name="category"><option value="">Tất cả</option><?php opts(all('SELECT id,name FROM video_categories ORDER BY id'),$category); ?></select></label>
<label>Sắp xếp<select name="sort"><option value="newest">Mới nhất</option><option value="popular" <?= $sort==='popular'?'selected':'' ?>>Xem nhiều nhất</option></select></label><button>Tìm video</button>
<?php if($q!==''): ?><a href="<?= e(url('browse',['q'=>$q])) ?>">Tìm trong bài viết →</a><?php endif; ?></form>
<?php if ($page==='video' && $current===1 && !$category && $q==='' && $sort!=='popular' && $videos):
$spotlight=public_videos(order:'v.featured DESC,v.views DESC,v.publish_at DESC',limit:'1')[0]??null;
if ($spotlight): ?><section class="video-spotlight"><?php section_title('Video nổi bật'); video_card($spotlight,true); ?></section><?php endif; endif; ?>
<section id="list-results" tabindex="-1" aria-label="Danh sách video">
<p class="meta"><?= $total ?> video</p><div class="video-list-grid"><?php foreach($videos as $v) video_card($v); ?></div>
<?php if(!$videos): ?><p class="empty"><?= $page==='saved_videos'?'Bạn chưa lưu video phù hợp.':'Chưa có video phù hợp hoặc đang chờ xuất bản.' ?></p><?php endif; ?>
<?php pagination($page,$current,$last,['q'=>$q,'category'=>$category,'sort'=>$sort]); ?></section>
<?php end_page();
