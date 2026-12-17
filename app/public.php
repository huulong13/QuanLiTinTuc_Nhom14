<?php
$user=signed_in();
$pages=['home'=>'Trang nhất','browse'=>'Khám phá tin tức','article'=>'Bài viết','login'=>'Đăng nhập','register'=>'Đăng ký','forgot'=>'Quên mật khẩu','reset'=>'Đặt lại mật khẩu','profile'=>'Hồ sơ','saved'=>'Bài đã lưu','likes'=>'Bài yêu thích','contact'=>'Góp ý và liên hệ','about'=>'Giới thiệu Mạch Tin','terms'=>'Điều khoản sử dụng','privacy'=>'Chính sách bảo mật','history'=>'Lịch sử đọc','following'=>'Chuyên mục yêu thích','notices'=>'Thông báo tin tức','newsletter'=>'Nhận bản tin','author'=>'Thông tin tác giả'];
if (!isset($pages[$page])) stop(404,'Không tìm thấy trang.');
if (in_array($page,['profile','saved','likes','history','following','notices'],true)) $user=require_user();
$item=null;
if ($page==='article') {
    $item=selected_post((int)get('id'));
    if (!$item || $item['status']!=='published') stop(404,'Không tìm thấy bài công khai.');
    if ($user) run('INSERT INTO pro_reading(user_id,post_id) VALUES(?,?) ON DUPLICATE KEY UPDATE read_at=NOW()',[$user['id'],$item['id']]);
    if ($_SERVER['REQUEST_METHOD']==='GET' && !str_contains(strtolower(($_SERVER['HTTP_SEC_PURPOSE']??'').' '.($_SERVER['HTTP_PURPOSE']??'')),'prefetch')) {
        $item['views']=record_content_view('post',(int)$item['id'])??$item['views'];
    }
}
if ($page==='author' && !row('SELECT id FROM users WHERE id=?',[(int)get('id')])) stop(404,'Không tìm thấy tác giả.');
begin_page($item['title']??$pages[$page],$page,$user,$error);
if ($page==='home'):
    $featured=public_posts('p.featured=1',[],limit:'4');
    $popular=pro_rank(); ?>
<div class="edition home-intro"><h1>Trang nhất</h1><time datetime="<?= date('Y-m-d') ?>"><?= e(vn_weekday()) ?>, <?= date('d/m/Y') ?></time></div>
<?php trending_topics(); ?>
<?php require __DIR__.'/cover-carousel.php'; ?>
<?php pro_ad('home'); ?>
<?php if (enabled_section('show_latest')):
    [$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM posts WHERE status='published'"),10);
    $latest=public_posts(limit:"$size OFFSET $offset"); ?>
<div class="front-columns"><section id="list-results" class="news-stream" tabindex="-1" aria-labelledby="stream-title">
<div class="section-head"><h2 id="stream-title">Tin mới nhất</h2><a href="<?= e(url('browse',['sort'=>'newest'])) ?>">Xem tất cả <?= newsroom_icon('arrow') ?></a></div>
<?php foreach($latest as $p) news_row($p); ?>
<?php if (!$latest): ?><p class="empty">Tòa soạn chưa xuất bản bài viết.</p><?php endif; pagination('home',$current,$last); ?></section>
<div class="home-sidebar">
<?php most_read($popular); news_timeline(); require __DIR__.'/social-follow.php'; ?>
</div></div>
<?php endif; ?>
<?php if (enabled_section('show_featured') && $featured): ?><section class="editor-picks"><?php section_title('Biên tập viên chọn',url('browse',['featured'=>1])); ?><div class="news-grid picks-grid"><?php foreach($featured as $p) story($p); ?></div></section><?php endif; ?>
<?php if(enabled_section('show_categories')): ?>
<?php foreach(all('SELECT id,name FROM categories WHERE parent_id IS NULL ORDER BY id') as $cat)
    news_desk($cat,public_posts('p.category_id=? OR c.parent_id=?',[$cat['id'],$cat['id']],limit:'5'));
endif;
if ($user): $recommended=public_posts('EXISTS(SELECT 1 FROM pro_follows f WHERE f.user_id=? AND f.category_id=p.category_id) AND NOT EXISTS(SELECT 1 FROM pro_reading r WHERE r.user_id=? AND r.post_id=p.id)',[$user['id'],$user['id']],limit:'3');
if ($recommended): ?><section><?php section_title('Đề xuất theo chuyên mục bạn theo dõi',url('following')); ?><div class="news-grid"><?php foreach($recommended as $entry) story($entry); ?></div></section><?php endif; endif;
elseif (in_array($page,['browse','saved','likes'],true)):
    $q=mb_substr(get('q'),0,100); $category=(int)get('category'); $tag=(int)get('tag'); $sort=get('sort');
    $terms=[];$args=[]; if(get('featured')==='1') $terms[]='p.featured=1';
    $period=(int)get('days');
    if (in_array($period,[7,30,365],true)) {
        $terms[]='p.publish_at>=?';
        $args[]=date('Y-m-d H:i:s',strtotime("-$period days"));
    }
    if (in_array($page,['saved','likes'],true)) {
        $terms[]='EXISTS(SELECT 1 FROM reactions r WHERE r.user_id=? AND r.post_id=p.id AND r.kind=?)';
        array_push($args,$user['id'],$page==='likes'?'like':'save');
    }
    if ($category) {
        $children=[];
        foreach(all('SELECT id,parent_id FROM categories') as $c) $children[(int)$c['parent_id']][]=(int)$c['id'];
        $queue=[$category]; $seen=[$category=>true];
        for ($i=0;$i<count($queue);$i++) foreach($children[$queue[$i]]??[] as $child) if (!isset($seen[$child])) { $seen[$child]=true; $queue[]=$child; }
        $terms[]='p.category_id IN ('.implode(',',array_fill(0,count($queue),'?')).')'; array_push($args,...$queue);
    }
    if ($tag) { $terms[]='EXISTS(SELECT 1 FROM post_tags t WHERE t.post_id=p.id AND t.tag_id=?)';$args[]=$tag; }
    $where=implode(' AND ',$terms) ?: '1=1';
    $highlight=search_tokens($q);
    [$match,,$searchArgs]=search_post_match($highlight);
    $searchFilter=$q===''?'1=1':$match;
    $total=count_of("SELECT COUNT(*) FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.status='published' AND ($where) AND ($searchFilter)",
        $q===''?$args:[...$args,...$searchArgs]);
    [$current,$last,$offset,$size]=page_data($total);
    $posts=$q!==''?searched_posts($where,$args,$q,$sort,$size,$offset):
        public_posts($where,$args,$sort==='popular'?'p.views DESC':'p.publish_at DESC',"$size OFFSET $offset"); ?>
<h1><?= e($q!==''&&$page==='browse'?'Kết quả tìm kiếm':$pages[$page]) ?></h1>
<?php if($page==='browse'): pro_ad('browse'); if ($user && $category && row('SELECT id FROM categories WHERE id=?',[$category])) {
    $following=(bool)row('SELECT user_id FROM pro_follows WHERE user_id=? AND category_id=?',[$user['id'],$category]);
    echo quick('follow',['id'=>$category,'enabled'=>$following?0:1],$following?'Bỏ theo dõi chuyên mục':'Theo dõi chuyên mục');
} endif; ?>
<form class="filters" method="get"><input type="hidden" name="page" value="<?= e($page) ?>"><?php if (get('featured')==='1'): ?><input type="hidden" name="featured" value="1"><?php endif; ?><label>Từ khóa<input name="q" value="<?= e($q) ?>" maxlength="100"></label>
<label>Chuyên mục<select name="category"><option value="">Tất cả</option><?php opts(all('SELECT id,name FROM categories ORDER BY name'),$category); ?></select></label>
<label>Thẻ<select name="tag"><option value="">Tất cả</option><?php opts(all('SELECT id,name FROM tags ORDER BY name'),$tag); ?></select></label>
<label>Thời gian<select name="days"><option value="">Tất cả</option><?php foreach([7,30,365] as $days): ?><option value="<?= $days ?>" <?= $period===$days?'selected':'' ?>><?= $days ?> ngày qua</option><?php endforeach; ?></select></label>
<label>Sắp xếp<select name="sort"><?php if($q!==""): ?><option value="relevance" <?= !in_array($sort,["newest","popular"],true)?"selected":"" ?>>Liên quan nhất</option><?php endif; ?><option value="newest" <?= $sort==="newest"?"selected":"" ?>>Mới nhất</option><option value="popular" <?= $sort==='popular'?'selected':'' ?>>Đọc nhiều</option></select></label><button>Tìm bài</button></form>
<?php if($page==='browse' && !$category && !$tag && get('featured')!=='1') search_video_preview($q); ?>
<section id="list-results" tabindex="-1" aria-label="Danh sách bài viết"><p class="meta"><?= $total ?> <?= $q!==""?"kết quả cho":"bài viết" ?><?php if($q!==""): ?> “<?= e($q) ?>”<?php endif; ?></p><div class="news-grid"><?php foreach($posts as $p) story($p,highlight:$highlight); ?></div>
<?php if(!$posts): ?><div class="search-empty"><?= newsroom_icon('search') ?><h2><?= match($page){'saved'=>'Chưa có bài đã lưu','likes'=>'Chưa có bài yêu thích',default=>'Chưa tìm thấy bài phù hợp'} ?></h2>
<p><?= match($page){'saved'=>'Bạn có thể lưu bài ngay trong trang bài viết.','likes'=>'Bạn có thể yêu thích bài ngay trong trang bài viết.',default=>'Thử từ khóa ngắn hơn hoặc bỏ bớt bộ lọc.'} ?></p><a href="<?= e(url('browse')) ?>">Xem tất cả bài viết <?= newsroom_icon('arrow') ?></a></div><?php endif; pagination($page,$current,$last,['q'=>$q,'category'=>$category,'tag'=>$tag,'sort'=>$sort,'days'=>$period,'featured'=>get('featured')]); ?></section><?php
elseif ($page==='article'): require __DIR__.'/article.php';
elseif ($page==='contact'): require __DIR__.'/contact.php';
elseif (in_array($page,['about','terms','privacy'],true)): require __DIR__.'/policy.php';
elseif (in_array($page,['history','following','notices','newsletter','author'],true)): pro_public_page($page,$user,$pages[$page]);
else: require __DIR__.'/account.php';
endif;
end_page();
