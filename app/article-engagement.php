<?php
$articleId=(int)$item['id'];
$articleUrl=rtrim($config['base_url'],'/').'/'.ltrim(url('article',['id'=>$articleId]),'/');
$likes=count_of("SELECT COUNT(*) FROM reactions WHERE post_id=? AND kind='like'",[$articleId]);
$comments=count_of("SELECT COUNT(*) FROM comments WHERE post_id=? AND status='visible'",[$articleId]);
$kinds=$user?array_column(all('SELECT kind FROM reactions WHERE user_id=? AND post_id=?',[$user['id'],$articleId]),'kind'):[];
$icons=[
    'like'=>'<path d="M20.8 8.6c0 4.6-8.8 9.4-8.8 9.4S3.2 13.2 3.2 8.6a4.8 4.8 0 0 1 8.8-2.7 4.8 4.8 0 0 1 8.8 2.7Z"/>',
    'save'=>'<path d="M6 4h12v16l-6-4-6 4z"/>',
    'share'=>'<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 10.5 6.8-4m-6.8 7 6.8 4"/>',
    'comment'=>'<path d="M20 11a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 14-5Z"/><path d="M9 11h6"/>',
    'eye'=>'<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/>',
];
$icon=static fn(string $id): string=>'<svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">'.$icons[$id].'</svg>';
?>
<div id="article-engagement" class="article-engagement" aria-label="Tương tác bài viết">
    <?php foreach(['like'=>['Yêu thích','Bỏ yêu thích'],'save'=>['Lưu bài','Bỏ lưu bài']] as $kind=>$names):
        $active=in_array($kind,$kinds,true);$label=$names[$active?1:0];
        $copy=$label.($kind==='like'?' · '.number_format($likes):'');
    ?>
    <?php if($user): ?>
    <form method="post"><?= csrf() ?>
        <input type="hidden" name="action" value="react"><input type="hidden" name="id" value="<?= $articleId ?>">
        <input type="hidden" name="kind" value="<?= e($kind) ?>"><input type="hidden" name="enabled" value="<?= $active?0:1 ?>">
        <button type="submit" class="article-action action-<?= e($kind) ?>" aria-pressed="<?= $active?'true':'false' ?>" title="<?= e($label) ?>"><?= $icon($kind) ?><span><?= e($copy) ?></span></button>
    </form>
    <?php else: ?><a class="article-action" href="<?= e(url('login')) ?>" title="<?= e('Đăng nhập để '.$names[0]) ?>"><?= $icon($kind) ?><span><?= e($copy) ?></span></a><?php endif; ?>
    <?php endforeach; ?>
    <details class="article-share" data-article-share>
        <summary class="article-action" title="Chia sẻ bài viết"><?= $icon('share') ?><span>Chia sẻ</span></summary>
        <div class="article-share-options">
            <a href="<?= e('https://www.facebook.com/sharer/sharer.php?'.http_build_query(['u'=>$articleUrl])) ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
            <a href="https://chat.zalo.me/" target="_blank" rel="noopener noreferrer" data-zalo-share title="Sao chép liên kết và mở Zalo Web">Zalo</a>
            <a href="<?= e('mailto:?'.http_build_query(['subject'=>$item['title'],'body'=>$articleUrl],'','&',PHP_QUERY_RFC3986)) ?>">Email</a>
            <button type="button" data-native-share data-share-url="<?= e($articleUrl) ?>" hidden>Ứng dụng khác</button>
            <button type="button" data-copy-article data-copy-url="<?= e($articleUrl) ?>">Sao chép liên kết</button>
        </div>
    </details>
    <a class="article-action" href="#article-comments" title="Đến phần bình luận"><?= $icon('comment') ?><span>Bình luận · <?= number_format($comments) ?></span></a>
    <button type="button" class="article-action" data-copy-article data-copy-url="<?= e($articleUrl) ?>" title="Sao chép liên kết" aria-label="Sao chép liên kết bài viết"><?= newsroom_icon('copy') ?><span>Sao chép</span></button>
    <span class="article-read-count" title="Lượt đọc bài viết"><?= $icon('eye') ?><span><?= number_format($item['views']) ?> lượt đọc</span></span>
    <span class="article-share-status" role="status" data-share-status></span>
</div>
