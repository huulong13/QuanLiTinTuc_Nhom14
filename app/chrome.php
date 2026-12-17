<?php
require_once __DIR__ . '/newsroom.php';
const NETWORKS = [
    'facebook'=>['Facebook','f'],'youtube'=>['YouTube','▶'],'instagram'=>['Instagram','◎'],
    'tiktok'=>['TikTok','♪'],'zalo'=>['Zalo','Z'],'contact_email'=>['Email','✉'],
];
function social_links(array $config): void {
    $links=[];
    foreach(NETWORKS as $key=>[$label,$icon]) {
        $value=$config[$key]??'';
        if ($value==='') continue;
        $links[]=[$label,$icon,$key==='contact_email'?'mailto:'.$value:$value];
    }
    if (!$links) return;
    ?><nav class="socials" aria-label="Mạng xã hội và email">
    <?php foreach($links as [$label,$icon,$href]): ?><a href="<?= e($href) ?>" <?= str_starts_with($href,'https://')?'target="_blank" rel="noopener noreferrer"':'' ?> aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><span aria-hidden="true"><?= e($icon) ?></span></a><?php endforeach; ?>
    </nav><?php
}
function brand_mark(array $config): void {
    if (!empty($config['logo_id'])) {
        $media=row('SELECT path FROM media WHERE id=?',[(int)$config['logo_id']]);
        if ($media) { ?><img class="brand-image" src="<?= e($media['path']) ?>" alt="" width="43" height="43"><?php return; }
    }
    ?><span class="mark" aria-hidden="true"><i></i><i></i><i></i></span><?php
}
function nav_categories(array $categories,int $parent=0): void {
    foreach($categories as $category) {
        $id=(int)$category['id'];
        if ((int)$category['parent_id']!==$parent) continue;
        $children=array_filter($categories,fn($item)=>(int)$item['parent_id']===$id);
        $href=url('browse',['category'=>$id]);
        ?><li><?php if ($children): ?><details><summary><?= e($category['name']) ?></summary>
        <?php if ($parent===0): ?>
        <div class="mega-panel"><ul><li><a class="mega-all" href="<?= e($href) ?>">Tất cả <?= e($category['name']) ?> <?= newsroom_icon('arrow') ?></a></li><?php nav_categories($categories,$id); ?></ul>
        <?php $picks=public_posts('p.category_id=? OR c.parent_id=?',[$id,$id],'p.featured DESC,p.views DESC,p.publish_at DESC','2');
        if ($picks): ?><div class="mega-picks"><strong>Tin nổi bật</strong><?php newsroom_links($picks); ?></div><?php endif; ?></div>
        <?php else: ?><ul><li><a href="<?= e($href) ?>">Tất cả <?= e($category['name']) ?></a></li><?php nav_categories($categories,$id); ?></ul><?php endif; ?></details>
        <?php else: ?><a href="<?= e($href) ?>"><?= e($category['name']) ?></a><?php endif; ?></li><?php
    }
}
function breadcrumbs(string $page,string $title): void {
    if ($page==='home') return;
    $parts=[['Trang nhất',url()]];
    $category=$page==='article'?(int)($GLOBALS['item']['category_id']??0):($page==='browse'?(int)get('category'):0);
    if ($category) {
        $path=[]; $seen=[];
        while ($category && !isset($seen[$category])) {
            $seen[$category]=true;
            $row=row('SELECT id,name,parent_id FROM categories WHERE id=?',[$category]);
            if (!$row) break;
            $path[]=[$row['name'],url('browse',['category'=>$row['id']])];
            $category=(int)$row['parent_id'];
        }
        $parts=array_merge($parts,array_reverse($path));
    }
    if (in_array($page,['posts','edit','media','categories','tags','users','comments','banners','settings','audit','reports','contacts','backups','calendar','cms_notices','flags','subscribers','versions','videos','video_edit','video_comments','video_stats'],true)) $parts[]=['CMS',url('admin')];
    ?><nav class="breadcrumbs" aria-label="Đường dẫn trang"><?php foreach($parts as [$label,$href]): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><span aria-hidden="true">›</span><?php endforeach; ?><span aria-current="page"><?= e($title) ?></span></nav><?php
}
function begin_page(string $title,string $page,?array $user,string $error,bool $cms=false): void {
    $config=settings(); $brand=$config['brand']; $categories=all('SELECT id,name,parent_id FROM categories ORDER BY name');
    $files=dirname(__DIR__).'/assets';
    ?><!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title.' · '.$brand) ?></title><link rel="stylesheet" href="assets/fonts/faces.css">
    <link rel="stylesheet" href="assets/site.css?v=<?= filemtime($files.'/site.css') ?>">
    <link rel="stylesheet" href="assets/upgrade.css?v=<?= filemtime($files.'/upgrade.css') ?>">
    <link rel="stylesheet" href="assets/video.css?v=<?= filemtime($files.'/video.css') ?>">
    <script src="assets/video.js?v=<?= filemtime($files.'/video.js') ?>" defer></script>
    <script src="assets/theme.js?v=<?= filemtime($files.'/theme.js') ?>"></script>
    <script src="assets/site.js?v=<?= filemtime($files.'/site.js') ?>" defer></script>
    <script src="assets/upgrade.js?v=<?= filemtime($files.'/upgrade.js') ?>" defer></script>
    <link rel="stylesheet" href="assets/pro.css?v=<?= filemtime($files.'/pro.css') ?>">
    <link rel="stylesheet" href="assets/machtin3.css?v=<?= filemtime($files.'/machtin3.css') ?>">
    <script src="assets/machtin3.js?v=<?= filemtime($files.'/machtin3.js') ?>" defer></script>
    <?php if($cms): ?>
    <?php if(in_array($page,['admin','reports'],true)): ?><script src="assets/vendor/chart.umd.min.js" defer></script><?php endif; ?>
    <script src="assets/pro-cms.js?v=<?= filemtime($files.'/pro-cms.js') ?>" defer></script>
    <?php if($page==='edit'): ?><script src="assets/vendor/tinymce/tinymce.min.js" defer></script>
    <script src="assets/editor-tinymce.js?v=<?= filemtime($files.'/editor-tinymce.js') ?>" defer></script><?php endif; ?>
    <?php else: ?><script src="assets/pro-reader.js?v=<?= filemtime($files.'/pro-reader.js') ?>" defer></script><?php endif; ?><?php if ($page === 'article'): ?>
    <link rel="stylesheet" href="assets/article-speech.css?v=<?= filemtime($files.'/article-speech.css') ?>">
    <script src="assets/article-speech.js?v=<?= filemtime($files.'/article-speech.js') ?>" defer></script>
    <?php endif; ?>
    <?php if (!$cms): ?>
    <link rel="stylesheet" href="assets/newsroom.css?v=<?= filemtime($files.'/newsroom.css') ?>">
    <script src="assets/newsroom.js?v=<?= filemtime($files.'/newsroom.js') ?>" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="assets/machtin4.css?v=<?= filemtime($files.'/machtin4.css') ?>">
    <link rel="stylesheet" href="assets/edition.css?v=<?= filemtime($files.'/edition.css') ?>"></head>
    <body data-page="<?= e($page) ?>" id="top" class="<?= $cms?'cms':'newsroom page-'.e($page) ?>"><a class="skip" href="#main">Đến nội dung</a>
    <div class="sticky-shell"><header class="top"><div class="shell mast">
    <a class="logo" href="<?= e(url()) ?>"><?php brand_mark($config); ?><span><?= e($brand) ?><small><?= $cms?'PHÒNG BIÊN TẬP':'BÁO TRỰC TUYẾN' ?></small></span></a>
    <time class="mast-date" datetime="<?= date('Y-m-d') ?>"><?= e(vn_weekday()) ?>, <?= date('d/m/Y') ?></time>
    <nav class="mast-actions" aria-label="Tài khoản và giao diện">
    <button type="button" class="quiet theme-toggle" data-theme-toggle hidden aria-pressed="false" aria-label="Chế độ tối"><?php if($cms): ?>Chế độ tối<?php else: ?><?= newsroom_icon('moon').newsroom_icon('sun') ?><?php endif; ?></button>
    <?php if (!$cms): ?><details class="theme-options"><summary title="Chế độ hiển thị" aria-label="Chọn giao diện"><?= newsroom_icon('settings') ?></summary><?= theme_picker() ?></details><?php endif; ?>
    <?php if ($user): ?><?php if(!$cms): ?><a class="mast-icon" href="<?= e(url('notices')) ?>" aria-label="Thông báo" title="Thông báo"><?= newsroom_icon('bell') ?></a><a class="mast-icon" href="<?= e(url('saved')) ?>" aria-label="Bài đã lưu" title="Bài đã lưu"><?= newsroom_icon('bookmark') ?></a><?php endif; ?><details class="account-menu"><summary>
    <?php if (!empty($user['avatar'])): ?><img class="account-avatar" src="<?= e($user['avatar']) ?>" alt="" width="30" height="30">
    <?php else: ?><span class="account-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'],0,1))) ?></span><?php endif; ?>
    <span><?= e($user['name']) ?></span></summary><div class="account-items"><?php if (has($user,STAFF)): ?><a href="<?= e(url('admin')) ?>">Phòng biên tập</a><?php endif; ?>
        <a href="<?= e(url('notices')) ?>">Thông báo<?php if($unread=pro_unread($user,false)): ?> <span class="badge-count"><?= $unread ?></span><?php endif; ?></a>
    <a href="<?= e(url('history')) ?>">Lịch sử đọc</a><a href="<?= e(url('following')) ?>">Đang theo dõi</a>
    <a href="<?= e(url('saved')) ?>">Bài đã lưu</a><a href="<?= e(url('saved_videos')) ?>">Video đã lưu</a><a href="<?= e(url('profile')) ?>">Hồ sơ</a><?= quick('logout',[],'Đăng xuất','quiet') ?></div></details>
    <?php else: ?><a href="<?= e(url('login')) ?>">Đăng nhập</a><a class="button small" href="<?= e(url('register')) ?>">Đăng ký</a><?php endif; ?></nav>
    </div></header>
    <?php if (!$cms): ?><div class="nav-band"><div class="shell nav-content upgraded-nav">
    <button type="button" class="secondary mobile-toggle" data-mobile-toggle aria-controls="primary-nav" aria-expanded="true" hidden><?= newsroom_icon('menu') ?> Chuyên mục</button>
    <nav id="primary-nav" class="primary-nav" aria-label="Điều hướng chính"><ul><li><a href="<?= e(url()) ?>">Trang nhất</a></li>
    <?php nav_categories(all("SELECT id,name,parent_id FROM categories WHERE show_in_menu=1 ORDER BY name")); ?><li><a href="<?= e(url('video')) ?>">Video</a></li><li><a href="<?= e(url('browse',['sort'=>'newest'])) ?>">Tin mới</a></li><li><a href="<?= e(url('browse',['sort'=>'popular'])) ?>">Đọc nhiều</a></li></ul></nav>
    <form method="get" action="index.php" class="header-search" role="search"><input type="hidden" name="page" value="browse"><input name="q" aria-label="Tìm tin" placeholder="Tìm tin..." maxlength="100" autocomplete="off" data-suggest-input aria-controls="suggest-results" aria-expanded="false"><button type="submit" aria-label="Tìm kiếm"><?= newsroom_icon('search') ?></button><div class="suggest-results" id="suggest-results" data-suggest-results hidden></div><div class="recent-searches" data-recent-searches hidden></div></form>
    </div></div><?php endif; ?></div><?php if(!$cms) pro_ticker(); ?>
    <main id="main" class="shell <?= $cms?'workbench':'' ?>"><?php if ($cms) cms_nav($page,$user); ?><div class="page-content">
    <?php breadcrumbs($page,$title); ?>
    <?php if(!$cms && $user && in_array($page,['profile','saved','likes','history','following','notices','saved_videos'],true)) reader_hub($page); ?>
    <?php if ($error): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($_SESSION['notice'])): ?><div class="notice" role="status"><?= e($_SESSION['notice']) ?></div><?php unset($_SESSION['notice']); endif; ?>
    <?php if (!$cms && isset($_SESSION['reaction_notice'])): ?><div class="news-toast" data-news-toast role="status"><?= e($_SESSION['reaction_notice']) ?></div><?php unset($_SESSION['reaction_notice']); endif; ?>
    <?php if (!$cms && !empty($config['announcement'])): ?><div class="notice" role="status"><?= e($config['announcement']) ?></div><?php endif;
}
function end_page(): void {
    $config=settings(); ?>
    </div></main><footer class="site-footer"><div class="shell"><div class="footer-grid">
    <div><a class="logo" href="<?= e(url()) ?>"><?php brand_mark($config); ?><span><?= e($config['brand']) ?><small>DỰ ÁN TIN TỨC</small></span></a><p><?= e($config['description']) ?></p><?php social_links($config); ?></div>
    <div><h2>Chuyên mục</h2><?php foreach(all('SELECT id,name FROM categories WHERE parent_id IS NULL ORDER BY name') as $cat): ?><a href="<?= e(url('browse',['category'=>$cat['id']])) ?>"><?= e($cat['name']) ?></a><?php endforeach; ?><a href="<?= e(url('browse')) ?>">Tất cả bài viết</a></div>
    <div><h2>Về Mạch Tin</h2><a href="<?= e(url('about')) ?>">Giới thiệu website</a><a href="<?= e(url('terms')) ?>">Điều khoản sử dụng</a><a href="<?= e(url('privacy')) ?>">Chính sách bảo mật</a></div>
    <div><h2>Liên hệ</h2><?php if (!empty($config['footer_contact'])): ?><p><?= nl2br(e($config['footer_contact'])) ?></p><?php endif; ?>
    <?php if (!empty($config['contact_email'])): ?><a href="mailto:<?= e($config['contact_email']) ?>"><?= e($config['contact_email']) ?></a><?php endif; ?><a href="<?= e(url('contact')) ?>">Góp ý và liên hệ</a><a href="<?= e(url('newsletter')) ?>">Nhận bản tin</a></div>
    </div><div class="footer-bottom"><p>© <?= date('Y').' '.e($config['brand']) ?> · Đồ án hệ thống quản lý tin tức</p><a href="#top">↑ Về đầu trang</a></div>
    <div class="footer-team">
        <p>Đồ án 4 · Nhóm 14 · Cao đẳng Công nghệ Thủ Đức</p>
        <p>Nguyễn Hữu Long · Huỳnh Tuấn Khang · Hồ Đức Mạnh</p>
    </div></div></footer>
    <?php mobile_reader_nav(); ?>
    <dialog id="confirm"><form method="dialog"><h2>Xác nhận thao tác</h2><p></p><div class="actions"><button value="cancel" class="quiet" autofocus>Hủy</button><button value="ok">Xác nhận</button></div></form></dialog>
    </body></html><?php
}
