<?php
// Xếp hạng từ số lượt đọc thực đã ghi nhận. Hòa điểm ưu tiên bài đăng gần hơn.
$slides=public_posts(order:'p.views DESC,p.publish_at DESC',limit:'5');
if (!$slides) return;
$coverPicks=public_posts('p.id NOT IN ('.implode(',',array_fill(0,count($slides),'?')).')',array_column($slides,'id'),'p.featured DESC,p.publish_at DESC','3');
?><div class="front-page-lead"><section class="hero-carousel" aria-label="Năm bài được đọc nhiều nhất" aria-roledescription="slideshow" data-carousel>
<div class="hero-track">
<?php foreach($slides as $index=>$slide):
    $href=url('article',['id'=>$slide['id']]); ?>
<article class="hero-slide <?= $index===0?'is-active':'' ?>" data-slide data-post="<?= (int)$slide['id'] ?>" aria-label="<?= ($index+1).' / '.count($slides) ?>" <?= $index===0?'':'inert' ?>>
    <a class="hero-photo" href="<?= e($href) ?>" aria-label="<?= e($slide['title']) ?>"><?php cover($slide,'',$index===0); ?>
    <?php if (!$slide['image']): ?><span class="hero-photo-empty"><?= e($slide['category']) ?></span><?php endif; ?></a>
    <div class="hero-copy"><span class="kicker"><?= e($slide['category']) ?></span>
    <h2><a href="<?= e($href) ?>"><?= e($slide['title']) ?></a></h2><p><?= e($slide['summary']) ?></p>
    <p class="hero-meta"><?= e(time_ago($slide['publish_at'])) ?> · <?= number_format($slide['views'],0,',','.') ?> lượt đọc</p><a class="button" href="<?= e($href) ?>">Đọc bài viết →</a></div>
</article>
<?php endforeach; ?></div>
</section>
<?php if($coverPicks): ?><aside class="front-briefs" aria-label="Tin biên tập"><h2>Đáng chú ý</h2><?php newsroom_links($coverPicks); ?></aside><?php endif; ?>
</div>
