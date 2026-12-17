<?php
require_once __DIR__.'/reader-hub.php';
function newsroom_icon(string $name): string {
    $paths=[
        'trash'=>'<path d="M3 6h18M9 6V4h6v2m4 0-1 14H6L5 6m5 4v6m4-6v6"/>',
        'settings'=>'<circle cx="12" cy="12" r="8"/><path d="M12 4v16m-4-2 4 2m0-16 4 2"/>',
        'copy'=>'<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 5a1 1 0 0 0-1-1H6a2 2 0 0 0-2 2v9a1 1 0 0 0 1 1"/>',
        'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/>',
        'bookmark'=>'<path d="M6 4h12v16l-6-4-6 4z"/>',
        'home'=>'<path d="m3 10 9-7 9 7v10h-6v-6H9v6H3z"/>',
        'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 5 0 0 1 16 0v2"/>',
        'moon'=>'<path d="M20.5 15.5A9 9 0 0 1 8.5 3.5a9 9 0 1 0 12 12Z"/>',
        'sun'=>'<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/>',
        'search'=>'<circle cx="10.8" cy="10.8" r="6.3"/><path d="m15.4 15.4 4.3 4.3"/>',
        'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'up'=>'<path d="M12 20V4m-6 6 6-6 6 6"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
        'play'=>'<path d="m9 5 11 7-11 7z" fill="currentColor" stroke="none"/>',
    ];
    return '<svg class="news-icon icon-'.e($name).'" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$name].'</svg>';
}

function newsroom_links(array $posts): void {
    foreach ($posts as $post): ?>
        <a class="brief-link" href="<?= e(url('article',['id'=>$post['id']])) ?>">
            <?php if (!empty($post['image'])): ?><img class="brief-image" src="<?= e($post['image']) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
            <span><small><?= e($post['category']) ?></small><strong><?= e($post['title']) ?></strong></span>
        </a>
    <?php endforeach;
}

function newsroom_article_sidebar(array $item): void {
    $args=[(int)$item['id']];
    $featured=public_posts('p.id<>?', $args, 'p.featured DESC,p.views DESC,p.publish_at DESC', '3');
    $exclude=[$args[0],...array_column($featured,'id')];
    $latest=public_posts('p.id NOT IN ('.implode(',',array_fill(0,count($exclude),'?')).')',$exclude,limit:'4');
    if (!$featured && !$latest) return; ?>
    <aside class="article-rail" aria-label="Đọc thêm">
        <?php if($featured): ?><section><?php section_title('Tin nổi bật',url('browse',['sort'=>'popular'])); newsroom_links($featured); ?></section><?php endif; ?>
        <?php if($latest): ?><section><?php section_title('Tin mới nhất',url('browse',['sort'=>'newest'])); newsroom_links($latest); ?></section><?php endif; ?>
    </aside>
    <?php
}

