<?php require __DIR__.'/chrome.php';
require __DIR__.'/frontpage.php';
function cms_nav(string $page,array $user): void {
    $links=['admin'=>['◈','Tổng quan'],'posts'=>['▤','Bài viết'],'videos'=>['▶','Quản lý Video'],'edit'=>['✎','Soạn bài'],'media'=>['▧','Thư viện ảnh'],'comments'=>['◌','Bình luận'],'reports'=>['▥','Báo cáo'],'categories'=>['⊞','Chuyên mục'],'tags'=>['#','Thẻ'],'users'=>['◎','Tài khoản'],'contacts'=>['✉','Liên hệ'],'banners'=>['▣','Quảng cáo'],'settings'=>['⚙','Cấu hình'],'audit'=>['≡','Nhật ký'],'backups'=>['⇩','Sao lưu'],'calendar'=>['▦','Lịch xuất bản'],'cms_notices'=>['◉','Thông báo'],'flags'=>['⚐','Báo cáo vi phạm'],'subscribers'=>['✉','Danh sách bản tin']];
    if (!has($user,MODERATORS)) $links=array_intersect_key($links,array_flip(['admin','posts','edit','media','videos']));
    elseif ($user['role']!=='admin') $links=array_intersect_key($links,array_flip(['admin','posts','edit','media','videos','comments','reports','calendar','cms_notices','flags']));
    ?>
<aside class="side"><details open><summary>Điều hướng CMS</summary><nav aria-label="CMS">
<?php
$groups=[
    'Biên tập'=>['home',['admin','posts','edit','videos','media','calendar']],
    'Độc giả và nội dung'=>['bell',['comments','flags','cms_notices','contacts','subscribers','categories','tags','banners']],
    'Hệ thống'=>['settings',['users','reports','settings','audit','backups']],
];
foreach ($groups as $heading=>[$icon,$keys]):
    $visible=array_intersect_key(array_flip($keys),$links);
    if (!$visible) continue; ?>
    <div class="cms-nav-group"><p><?= e($heading) ?></p>
    <?php foreach($visible as $key=>$_): ?><a href="<?= e(url($key)) ?>" <?= $page===$key?'aria-current="page"':'' ?>><?= newsroom_icon($icon) ?><?= e($links[$key][1]) ?><?php if($key==='cms_notices' && ($n=pro_unread($user,true))): ?> <span class="badge-count"><?= $n ?></span><?php endif; ?></a><?php endforeach; ?></div>
<?php endforeach; ?>
<div class="cms-nav-group"><a href="<?= e(url('posts',['status'=>'trash'])) ?>"><?= newsroom_icon('trash') ?>Thùng rác</a><a href="<?= e(url()) ?>"><?= newsroom_icon('arrow') ?>Xem website</a></div>
</nav></details></aside><?php }
function quick(string $action,array $fields,string $text,string $class='secondary',string $confirm=''): string {
    $hidden=csrf().'<input type="hidden" name="action" value="'.e($action).'">';
    foreach($fields as $key=>$value) $hidden.='<input type="hidden" name="'.e($key).'" value="'.e($value).'">';
    return '<form method="post" class="inline"'.($confirm?' data-confirm="'.e($confirm).'"':'').'>'.$hidden.'<button class="'.e($class).'">'.e($text).'</button></form>';
}
function pagination(string $page,int $current,int $last,array $params=[]): void {
    $href=fn(int $number): string => e(url($page,['p'=>$number]+$params).'#list-results');
    $first=max(1,min($current-2,$last-4));
    $range=array_unique([1,...range($first,min($last,$first+4)),$last]);
    ?><nav class="pages" aria-label="Phân trang">
    <?php if ($current>1): ?><a class="page-step" rel="prev" href="<?= $href($current-1) ?>">Trước</a>
    <?php else: ?><span class="page-step" role="link" aria-disabled="true">Trước</span><?php endif; ?>
    <?php $previous=0; foreach($range as $number): ?>
        <?php if ($previous && $number>$previous+1): ?><span class="page-gap" aria-hidden="true">…</span><?php endif; ?>
        <?php if ($number===$current): ?><span class="page-number" aria-current="page" aria-label="Trang <?= $number ?>"><?= $number ?></span>
        <?php else: ?><a class="page-number" aria-label="Trang <?= $number ?>" href="<?= $href($number) ?>"><?= $number ?></a><?php endif; ?>
    <?php $previous=$number; endforeach; ?>
    <?php if ($current<$last): ?><a class="page-step" rel="next" href="<?= $href($current+1) ?>">Sau</a>
    <?php else: ?><span class="page-step" role="link" aria-disabled="true">Sau</span><?php endif; ?>
    </nav><?php
}
function opts(array $items,int $selected=0,string $label='name'): void {
    foreach($items as $item) echo '<option value="'.(int)$item['id'].'"'.((int)$item['id']===$selected?' selected':'').'>'.e($item[$label]).'</option>';
}
function cover(array $item,string $class='',bool $eager=false): void {
    if (!empty($item['image'])) echo '<img class="'.e($class).'" src="'.e($item['image']).'" alt="'.e($item['alt']??$item['title']).'" loading="'.($eager?'eager':'lazy').'" decoding="async">';
}
function story(array $item,string $class='',bool $eager=false,array $highlight=[]): void { ?>
<article class="story <?= e($class) ?>">
<?php if (!empty($item['image'])): ?><a href="<?= e(url('article',['id'=>$item['id']])) ?>"><?php cover($item,'cover',$eager); ?></a><?php endif; ?>
<div class="story-text"><span class="kicker"><?= search_highlight($item['category'],$highlight) ?></span>
<h2><a href="<?= e(url('article',['id'=>$item['id']])) ?>"><?= search_highlight($item['title'],$highlight) ?></a></h2>
<p><?= search_highlight(search_excerpt($item,$highlight),$highlight) ?></p>
<?php if($highlight && !empty($item['search_tags'])): ?><div class="search-matched-tags"><?php
    foreach(json_decode($item['search_tags'],true)??[] as $tag) {
        $marked=search_highlight($tag,$highlight);
        if (str_contains($marked,'<mark>')) echo '<span>#'.$marked.'</span>';
    }
?></div><?php endif; ?><small><?= e($item['author']) ?> · <time datetime="<?= e(date('c',strtotime((string)$item['publish_at']))) ?>" title="<?= e(stamp($item['publish_at'])) ?>"><?= e(time_ago($item['publish_at'])) ?></time> · <?= number_format($item['views'],0,',','.') ?> lượt đọc<?php if(isset($item['reading_text'])): ?> · <?= reading_minutes($item['reading_text']) ?> phút đọc<?php endif; ?></small><?php story_save($item); ?></div>
</article><?php }
function section_title(string $title,?string $link=null): void { ?>
<div class="section-head"><h2><?= e($title) ?></h2><?php if ($link): ?><a href="<?= e($link) ?>">Xem tất cả <?= newsroom_icon('arrow') ?></a><?php endif; ?></div>
<?php }
function public_posts(string $where='1=1',array $args=[],string $order='p.publish_at DESC',string $limit='12',array $orderArgs=[],bool $searchPreview=false): array {
    $extra=$searchPreview?',p.body search_body,(SELECT JSON_ARRAYAGG(t.name) FROM post_tags pt JOIN tags t ON t.id=pt.tag_id WHERE pt.post_id=p.id) search_tags':'';
    return all("SELECT p.id,p.title,p.summary,p.category_id,p.sample,p.publish_at,p.views,p.featured,c.name category,u.name author,m.path image,m.title alt,REGEXP_REPLACE(p.body, '<[^>]*>', ' ') reading_text $extra
        FROM posts p JOIN categories c ON c.id=p.category_id JOIN users u ON u.id=p.author_id LEFT JOIN media m ON m.id=p.cover_id
        WHERE p.status='published' AND ($where) ORDER BY $order,p.id DESC LIMIT $limit",[...$args,...$orderArgs]);
}
