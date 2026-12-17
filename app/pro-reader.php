<?php
require_once __DIR__ . '/article-speech.php';
function pro_ticker(): void {
    $items=public_posts(order:'p.featured DESC,p.publish_at DESC',limit:'6');
    if (!$items) return;
    ?><aside class="ticker" aria-label="Tin nóng"><div class="shell ticker-row">
    <strong>Tin nóng</strong><div class="ticker-viewport"><div class="ticker-track">
    <?php for($copy=0;$copy<2;$copy++): ?><div class="ticker-items" <?= $copy?'aria-hidden="true" inert':'' ?>>
    <?php foreach($items as $item): ?><a href="<?= e(url('article',['id'=>$item['id']])) ?>"><?= e($item['title']) ?></a><?php endforeach; ?>
    </div><?php endfor; ?></div></div><button type="button" class="ticker-toggle" data-ticker-toggle hidden aria-pressed="false">Tạm dừng</button></div></aside><?php
}
function pro_article_tools(array $item): void {
    $plain=trim(html_entity_decode(strip_tags(preg_replace('~</(?:p|li|h[23]|tr)>|<br\s*/?>~i',' ',$item['body'])),ENT_QUOTES|ENT_HTML5,'UTF-8'));
    $tokens=preg_split('/\s+/u',$plain,-1,PREG_SPLIT_NO_EMPTY);
    $minutes=max(1,(int)ceil(count($tokens?:[])/220));
    ?><div class="reader-tools article-toolbar">
    <?php article_speech_controls($item); ?>
    <div class="article-reading-options">
        <span class="meta article-reading-time"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/></svg><?= $minutes ?> phút đọc</span>
        <div class="article-font-tools" data-reading-tools hidden>
            <button type="button" data-font-step="-1" aria-label="Giảm cỡ chữ">A−</button>
            <button type="button" data-font-step="1" aria-label="Tăng cỡ chữ">A+</button>
        </div>
    </div>
    <p class="meta" data-speech-status role="status" hidden></p>
    </div><?php
}
function pro_flag_form(string $kind,int $id): void { ?>
<details class="flag-form"><summary>Báo cáo vi phạm</summary>
<form method="post"><?= csrf() ?><input type="hidden" name="action" value="flag"><input type="hidden" name="kind" value="<?= e($kind) ?>"><input type="hidden" name="id" value="<?= $id ?>">
<label>Lý do<textarea name="reason" minlength="5" maxlength="500" rows="2" required></textarea></label><button>Gửi báo cáo</button></form></details><?php
}
function pro_ad(string $slot): void {
    if (!enabled_section('show_banner') || !($banner=pro_banner($slot))) return;
    ?><aside class="ad"><small>QUẢNG CÁO</small><a href="<?= e($banner['url']) ?>" rel="sponsored noopener noreferrer" target="_blank"><img src="<?= e($banner['path']) ?>" alt="<?= e($banner['title']) ?>" loading="lazy"></a></aside><?php
}
function pro_notices(array $user,bool $cms): void {
    [$where,$args]=pro_event_query($user,$cms);
    $source=pro_event_source();
    $params=[$user['id'],...$args];
    [$current,$last,$offset,$size]=page_data(count_of("SELECT COUNT(*) FROM $source WHERE $where",$params));
    $events=all("SELECT n.*,r.event_id AS seen FROM $source WHERE $where ORDER BY n.id DESC LIMIT $size OFFSET $offset",$params);
    $section=$cms?'cms_notices':'notices'; ?>
<section class="panel" id="list-results" tabindex="-1">
<div class="section-head"><h2>Thông báo</h2><?php if ($events) echo quick('mark_notices',['channel'=>$cms?'cms':'reader'],'Đánh dấu tất cả đã đọc'); ?></div>
<?php if(!$events): ?><p class="empty"><?= $cms?'Chưa có thông báo biên tập.':'Theo dõi chuyên mục để nhận thông báo bài mới.' ?></p><?php endif; ?>
<ul class="notice-list"><?php foreach($events as $event):
    $href=url($event['destination'],match($event['destination']){'article','edit'=>['id'=>$event['post_id']],'watch','video_edit'=>['id'=>$event['video_id']],default=>[]}); ?>
<li><div><a href="<?= e($href) ?>"><?= e($event['title']) ?></a><small><?= e(stamp($event['created_at'])) ?></small></div>
<?php if(!$event['seen']): ?><?= quick('mark_notices',['channel'=>$cms?'cms':'reader','id'=>$event['id']],'Đã đọc') ?><?php endif; ?></li>
<?php endforeach; ?></ul><?php pagination($section,$current,$last); ?></section><?php
}
function pro_public_page(string $page,?array $user,string $title): void {
    if ($page==='notices') { echo '<h1>'.e($title).'</h1>'; pro_notices($user,false); return; }
    if ($page==='newsletter') { ?>
<section class="narrow site-info"><h1>Bản tin Mạch Tin</h1><div class="panel"><p>Đăng ký danh sách nhận bản tin bằng email của tài khoản.</p>
<?php if($user): $on=(bool)row('SELECT user_id FROM pro_newsletter WHERE user_id=?',[$user['id']]); ?>
<p><strong><?= e($user['email']) ?></strong> · <?= $on?'Đang đăng ký':'Chưa đăng ký' ?></p>
<?= quick('newsletter',['enabled'=>$on?0:1],$on?'Hủy đăng ký':'Đăng ký nhận bản tin') ?>
<?php else: ?><a class="button" href="<?= e(url('login')) ?>">Đăng nhập để đăng ký</a><?php endif; ?>
</div></section><?php return; }
    if ($page==='following') { ?>
<h1>Chuyên mục đang theo dõi</h1><div class="news-grid">
<?php $categories=all('SELECT id,name,EXISTS(SELECT 1 FROM pro_follows WHERE user_id=? AND category_id=c.id) AS followed FROM categories c ORDER BY name',[$user['id']]);
foreach($categories as $c): ?><section class="panel"><h2><a href="<?= e(url('browse',['category'=>$c['id']])) ?>"><?= e($c['name']) ?></a></h2>
<?= quick('follow',['id'=>$c['id'],'enabled'=>$c['followed']?0:1,'return_page'=>'following'],$c['followed']?'Bỏ theo dõi':'Theo dõi') ?></section><?php endforeach; ?>
</div><?php return; }
    $author=$page==='author'?row('SELECT u.id,u.name,a.path avatar FROM users u LEFT JOIN user_avatars a ON a.user_id=u.id WHERE u.id=?',[(int)get('id')]):null;
    if ($page==='author'&&!$author) return;
    $where=$author?'p.author_id=?':'EXISTS(SELECT 1 FROM pro_reading h WHERE h.user_id=? AND h.post_id=p.id)';
    $args=[$author['id']??$user['id']];
    $total=count_of("SELECT COUNT(*) FROM posts p WHERE p.status='published' AND $where",$args);
    [$current,$last,$offset,$size]=page_data($total);
    $order=$author?'p.publish_at DESC':'(SELECT h.read_at FROM pro_reading h WHERE h.user_id=? AND h.post_id=p.id) DESC';
    $cards=public_posts($where,$author?$args:[...$args,$user['id']],$order,"$size OFFSET $offset");
    ?><section id="list-results" tabindex="-1">
    <?php if (!empty($author['avatar'])): ?><img class="account-avatar" src="<?= e($author['avatar']) ?>" alt="" width="30" height="30"><?php endif; ?>
    <h1><?= e($author?$author['name']:$title) ?></h1><p class="meta"><?= $total ?> bài viết</p>
    <?php if($page==='history' && $cards) echo quick('clear_history',[],'Xóa toàn bộ lịch sử','secondary','Xóa toàn bộ lịch sử đọc của tài khoản này?'); ?>
    <div class="news-grid"><?php foreach($cards as $card): ?><div class="history-story"><?php story($card); ?>
    <?php if ($page==='history') echo quick('clear_history',['id'=>$card['id']],'Xóa khỏi lịch sử','quiet','Xóa bài này khỏi lịch sử đọc?'); ?></div><?php endforeach; ?></div>
    <?php if(!$cards): ?><p class="empty">Chưa có bài viết trong danh sách.</p><?php endif; ?>
    <?php pagination($page,$current,$last,$author?['id'=>$author['id']]:[]); ?></section><?php
}
