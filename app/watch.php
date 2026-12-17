<div class="article-layout video-layout"><article class="article">
<a class="kicker" href="<?= e(url('video',['category'=>$item['category_id']])) ?>"><?= e($item['category']) ?> · Video</a>
<h1><?= e($item['title']) ?></h1>
<div class="article-meta"><?= e($item['author']) ?> · <?= e(stamp($item['publish_at'])) ?> · <span data-video-counter><?= number_format((int)$item['views']) ?></span> lượt xem<?php if($item['duration']): ?> · <?= e(video_duration((int)$item['duration'])) ?><?php endif; ?></div>
<?php render_video_player($item); ?>
<p class="video-description"><?= nl2br(e($item['description'])) ?></p>
<div class="actions"><?php if($user):
    $kinds=array_column(all('SELECT kind FROM video_reactions WHERE user_id=? AND video_id=?',[$user['id'],$item['id']]),'kind');
    foreach(['like'=>['Yêu thích','Bỏ thích'],'save'=>['Lưu video','Bỏ lưu']] as $kind=>$labels){
        $enabled=in_array($kind,$kinds,true);
        echo quick('video_react',['id'=>$item['id'],'kind'=>$kind,'enabled'=>$enabled?0:1],$labels[$enabled?1:0]);
    }
else: ?><a href="<?= e(url('login')) ?>">Đăng nhập để yêu thích hoặc lưu video</a><?php endif; ?>
<?php $publicUrl=rtrim($config['base_url'],'/').'/'.ltrim(url('watch',['id'=>$item['id']]),'/'); ?>
<a class="button secondary" href="<?= e('https://www.facebook.com/sharer/sharer.php?'.http_build_query(['u'=>$publicUrl])) ?>" rel="noopener noreferrer" target="_blank">Chia sẻ Facebook</a>
<a class="button secondary" href="https://chat.zalo.me/" target="_blank" rel="noopener noreferrer" data-zalo-share>Chia sẻ Zalo</a>
<button type="button" class="secondary" data-copy-article>Sao chép liên kết</button><span role="status" data-share-status></span></div>
<section class="comment-section"><h2>Bình luận video</h2>
<?php $threads=[]; foreach(all("SELECT c.*,u.name FROM video_comments c JOIN users u ON u.id=c.user_id WHERE c.video_id=? AND c.status='visible' ORDER BY c.id",[$item['id']]) as $comment) $threads[(int)$comment['parent_id']][]=$comment; ?>
<?php foreach($threads[0]??[] as $top): ?><div class="comment"><strong><?= e($top['name']) ?></strong><small><?= e(stamp($top['created_at'])) ?></small><p><?= nl2br(e($top['body'])) ?></p>
<?php if($user): ?><button type="button" class="quiet" data-reply="<?= (int)$top['id'] ?>" data-name="<?= e($top['name']) ?>">Trả lời</button><?php endif; ?>
<?php foreach($threads[(int)$top['id']]??[] as $reply): ?><div class="comment reply"><strong><?= e($reply['name']) ?></strong><small><?= e(stamp($reply['created_at'])) ?></small><p><?= nl2br(e($reply['body'])) ?></p></div><?php endforeach; ?></div><?php endforeach; ?>
<?php if(empty($threads[0])): ?><p class="meta">Chưa có bình luận công khai.</p><?php endif; ?>
<?php if($user): ?><form method="post" id="comment-form"><?= csrf() ?><input type="hidden" name="action" value="video_comment"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="parent_id" value=""><p data-reply-info hidden></p><button type="button" class="quiet" data-reply-clear hidden>Bỏ trả lời</button><label>Nội dung<textarea name="body" rows="4" maxlength="1500" required><?= e(post('body')) ?></textarea></label><button>Gửi bình luận</button></form><?php else: ?><a href="<?= e(url('login')) ?>">Đăng nhập để bình luận</a><?php endif; ?>
</section></article>
<aside class="related"><h2>Video liên quan</h2>
<?php $related=public_videos('v.category_id=? AND v.id<>?',[$item['category_id'],$item['id']],limit:'3');
foreach($related as $v) video_card($v);
if(!$related): ?><p class="meta">Chưa có video khác cùng chuyên mục.</p><?php endif; ?>
</aside></div>
<?php $recommended=public_videos('v.id<>? AND v.category_id<>?',[$item['id'],$item['category_id']],order:'v.views DESC,v.publish_at DESC',limit:'4');
if($recommended): section_title('Video đề xuất',url('video',['sort'=>'popular'])); ?><div class="video-list-grid"><?php foreach($recommended as $v) video_card($v); ?></div><?php endif; ?>
