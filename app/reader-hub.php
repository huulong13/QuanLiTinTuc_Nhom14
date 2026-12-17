<?php
function reading_minutes(string $text): int {
    $words=preg_split('/\s+/u',trim(html_entity_decode($text,ENT_QUOTES|ENT_HTML5,'UTF-8')),-1,PREG_SPLIT_NO_EMPTY);
    return max(1,(int)ceil(count($words?:[])/220));
}
function story_save(array $item): void {
    $reader=signed_in();
    if (!$reader): ?><span class="story-save"><a href="<?= e(url('login')) ?>" title="Đăng nhập để lưu bài"><?= newsroom_icon('bookmark') ?> Lưu bài</a></span><?php return; endif;
    static $saved;
    $saved??=array_fill_keys(array_column(all("SELECT post_id FROM reactions WHERE user_id=? AND kind='save'",[$reader['id']]),'post_id'),true);
    $active=isset($saved[$item['id']]); ?>
    <form class="story-save" method="post"><?= csrf() ?>
        <input type="hidden" name="action" value="react"><input type="hidden" name="kind" value="save">
        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="enabled" value="<?= $active?0:1 ?>">
        <button type="submit" title="<?= $active?'Bỏ lưu bài':'Lưu bài' ?>" aria-pressed="<?= $active?'true':'false' ?>"><?= newsroom_icon('bookmark') ?> <?= $active?'Đã lưu':'Lưu bài' ?></button>
    </form>
<?php }
function comment_byline(array $comment): string {
    $avatar=!empty($comment['avatar'])
        ? '<img src="'.e($comment['avatar']).'" alt="" width="34" height="34" loading="lazy">'
        : '<span class="comment-initial" aria-hidden="true">'.e(mb_strtoupper(mb_substr($comment['name'],0,1))).'</span>';
    $badge=in_array($comment['role']??'',STAFF,true)?' <span class="comment-badge">'.e(ROLES[$comment['role']]).'</span>':'';
    return '<div class="comment-byline">'.$avatar.'<div><strong>'.e($comment['name']).'</strong>'.$badge.'<small><time datetime="'.e(date('c',strtotime($comment['created_at']))).'" title="'.e(stamp($comment['created_at'])).'">'.e(time_ago($comment['created_at'])).'</time></small></div></div>';
}
/** Dựng cây bình luận đệ quy: mỗi bình luận có nút Trả lời, luồng con thu gọn được. */
function render_comment_thread(array $threads,int $parentId,int $depth,?array $user): void {
    foreach ($threads[$parentId]??[] as $comment):
        $id=(int)$comment['id']; $children=$threads[$id]??[];
        $descendants=0; $stack=$children;
        while ($stack) { $node=array_pop($stack); $descendants++; array_push($stack,...($threads[(int)$node['id']]??[])); } ?>
<div class="comment depth-<?= min($depth,COMMENT_MAX_DEPTH) ?>" id="comment-<?= $id ?>">
<?= comment_byline($comment) ?><p><?= nl2br(e($comment['body'])) ?></p>
<div class="comment-actions"><?php if($user): ?><button type="button" class="quiet" data-reply="<?= $id ?>" data-name="<?= e($comment['name']) ?>">Trả lời</button><?php pro_flag_form('comment',$id); else: ?><a href="<?= e(url('login')) ?>">Trả lời</a><?php endif; ?>
<?php if($children): ?><button type="button" class="quiet comment-toggle" aria-expanded="true" aria-controls="replies-<?= $id ?>" data-thread-toggle data-count="<?= $descendants ?>">Thu gọn <?= $descendants ?> trả lời</button><?php endif; ?></div>
<?php if($children): ?><div class="comment-replies" id="replies-<?= $id ?>"><?php render_comment_thread($threads,$id,$depth+1,$user); ?></div><?php endif; ?>
</div>
<?php endforeach;
}
function theme_picker(): string {
    return '<label>Giao diện<select data-theme-preference aria-label="Giao diện"><option value="system">Theo thiết bị</option><option value="light">Sáng</option><option value="dark">Tối</option></select></label>';
}
function reader_hub(string $page): void {
    $links=['profile'=>'Hồ sơ','saved'=>'Đã lưu','likes'=>'Yêu thích','history'=>'Lịch sử đọc','following'=>'Đang theo dõi','notices'=>'Thông báo','saved_videos'=>'Video đã lưu']; ?>
    <nav class="reader-hub" aria-label="Trung tâm cá nhân">
        <?php foreach($links as $key=>$label): ?><a href="<?= e(url($key)) ?>" <?= $key===$page?'aria-current="page"':'' ?>><?= e($label) ?></a><?php endforeach; ?>
        <?= quick('logout',[],'Đăng xuất','quiet') ?>
    </nav>
<?php }
function mobile_reader_nav(): void {
    $links=['home'=>['home','Trang chủ'],'browse'=>['search','Khám phá'],'video'=>['play','Video'],'saved'=>['bookmark','Đã lưu'],'profile'=>['user','Cá nhân']]; ?>
    <nav class="mobile-reader-nav" aria-label="Điều hướng nhanh">
        <?php foreach($links as $key=>[$icon,$label]): ?><a href="<?= e(url($key)) ?>" data-mobile-page="<?= e($key) ?>"><?= newsroom_icon($icon) ?><span><?= e($label) ?></span></a><?php endforeach; ?>
    </nav>
<?php }

