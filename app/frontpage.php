<?php
// Mạch Tin 4.0 · Các khối trình bày kiểu báo điện tử cho trang nhất và trang chuyên mục.

/** Thông tin phụ dưới tiêu đề: chuyên mục · thời gian tương đối · lượt đọc. */
function news_meta(array $item,bool $withCategory=true): string {
    $parts=[];
    if ($withCategory) $parts[]='<a class="news-meta-cat" href="'.e(url('browse',['category'=>$item['category_id']])).'">'.e($item['category']).'</a>';
    $parts[]='<time datetime="'.e(date('c',strtotime((string)$item['publish_at']))).'" title="'.e(stamp($item['publish_at'])).'">'.e(time_ago($item['publish_at'])).'</time>';
    $parts[]=number_format((int)$item['views'],0,',','.').' lượt đọc';
    if (isset($item['reading_text'])) $parts[]=reading_minutes($item['reading_text']).' phút đọc';
    return '<p class="news-meta">'.implode('<span aria-hidden="true">·</span>',$parts).'</p>';
}

/** Một dòng tin trong luồng "Tin mới nhất": ảnh nhỏ bên trái, tiêu đề + sapo bên phải. */
function news_row(array $item): void {
    $href=e(url('article',['id'=>$item['id']])); ?>
<article class="news-row">
    <?php if (!empty($item['image'])): ?><a class="news-row-photo" href="<?= $href ?>" tabindex="-1" aria-hidden="true"><?php cover($item); ?></a><?php endif; ?>
    <div class="news-row-text">
        <h3><a href="<?= $href ?>"><?= e($item['title']) ?></a></h3>
        <p class="news-row-sapo"><?= e($item['summary']) ?></p>
        <?= news_meta($item) ?>
    </div>
</article>
<?php }

/** Khối chuyên mục: một bài chính lớn và danh sách tiêu đề phụ. */
function news_desk(array $category,array $stories): void {
    if (!$stories) return;
    $lead=array_shift($stories);
    $subs=all('SELECT id,name FROM categories WHERE parent_id=? ORDER BY name',[$category['id']]); ?>
<section class="news-desk desk-layout" aria-labelledby="desk-<?= (int)$category['id'] ?>">
    <header class="desk-head">
        <h2 id="desk-<?= (int)$category['id'] ?>"><a href="<?= e(url('browse',['category'=>$category['id']])) ?>"><?= e($category['name']) ?></a></h2>
        <?php if ($subs): ?><nav aria-label="Chuyên mục con của <?= e($category['name']) ?>"><?php foreach($subs as $sub): ?><a href="<?= e(url('browse',['category'=>$sub['id']])) ?>"><?= e($sub['name']) ?></a><?php endforeach; ?></nav><?php endif; ?>
        <a class="desk-more" href="<?= e(url('browse',['category'=>$category['id']])) ?>">Xem thêm <?= newsroom_icon('arrow') ?></a>
    </header>
    <div class="desk-body">
        <article class="desk-lead">
            <?php if (!empty($lead['image'])): ?><a href="<?= e(url('article',['id'=>$lead['id']])) ?>" tabindex="-1" aria-hidden="true"><?php cover($lead); ?></a><?php endif; ?>
            <h3><a href="<?= e(url('article',['id'=>$lead['id']])) ?>"><?= e($lead['title']) ?></a></h3>
            <p><?= e($lead['summary']) ?></p><?= news_meta($lead,false) ?>
        </article>
        <ul class="desk-list">
            <?php foreach($stories as $story): ?><li>
                <?php if (!empty($story['image'])): ?><a href="<?= e(url('article',['id'=>$story['id']])) ?>" tabindex="-1" aria-hidden="true"><?php cover($story); ?></a><?php endif; ?>
                <div><h4><a href="<?= e(url('article',['id'=>$story['id']])) ?>"><?= e($story['title']) ?></a></h4><?= news_meta($story,false) ?></div>
            </li><?php endforeach; ?>
        </ul>
    </div>
</section>
<?php }

/** Dải "Chủ đề nóng": các thẻ có nhiều bài công khai nhất trong 30 ngày. */
function trending_topics(): void {
    $topics=all("SELECT t.id,t.name,COUNT(*) n FROM tags t JOIN post_tags pt ON pt.tag_id=t.id JOIN posts p ON p.id=pt.post_id
        WHERE p.status='published' GROUP BY t.id,t.name ORDER BY SUM(p.views) DESC,n DESC LIMIT 8");
    if (!$topics) return; ?>
<nav class="trending-topics" aria-label="Chủ đề nóng"><strong><?= newsroom_icon('arrow') ?>Chủ đề nóng</strong>
<?php foreach($topics as $topic): ?><a href="<?= e(url('browse',['tag'=>$topic['id']])) ?>">#<?= e($topic['name']) ?></a><?php endforeach; ?></nav>
<?php }

/** Dòng thời gian tin trong ngày (giờ:phút + tiêu đề). */
function news_timeline(int $limit=8): void {
    $items=public_posts(limit:(string)$limit);
    if (!$items) return; ?>
<aside class="news-timeline" aria-labelledby="timeline-title"><h2 id="timeline-title">Dòng thời gian</h2><ol>
<?php foreach($items as $item): ?><li><time datetime="<?= e(date('c',strtotime($item['publish_at']))) ?>"><?= e(date('H:i',strtotime($item['publish_at']))) ?><small><?= e(date('d/m',strtotime($item['publish_at']))) ?></small></time>
<a href="<?= e(url('article',['id'=>$item['id']])) ?>"><?= e($item['title']) ?></a></li><?php endforeach; ?>
</ol><a class="timeline-more" href="<?= e(url('browse',['sort'=>'newest'])) ?>">Tất cả tin mới <?= newsroom_icon('arrow') ?></a></aside>
<?php }

/** Bảng xếp hạng "Đọc nhiều" có số thứ tự lớn. */
function most_read(array $popular): void {
    if (!$popular) return; ?>
<aside class="popular most-read" aria-labelledby="most-read-title"><h2 id="most-read-title">Đọc nhiều nhất</h2><ol>
<?php foreach($popular as $i=>$p): ?><li><span><?= $i+1 ?></span><div><a href="<?= e(url('article',['id'=>$p['id']])) ?>"><?= e($p['title']) ?></a><small><?= e($p['category']) ?> · <?= number_format((int)$p['views'],0,',','.') ?> lượt đọc</small></div></li><?php endforeach; ?>
</ol></aside>
<?php }
