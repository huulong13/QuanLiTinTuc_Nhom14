<div class="reading-progress" data-reading-progress aria-hidden="true"><span></span></div>
<div class="article-layout editorial-detail"><article class="article">
<a class="kicker" href="<?= e(url('browse',['category'=>$item['category_id']])) ?>"><?= e($item['category']) ?></a>
<h1><?= e($item['title']) ?></h1><p class="standfirst"><?= e($item['summary']) ?></p>
<div class="article-meta article-byline">
<?php if (!empty($item['author_avatar'])): ?><img src="<?= e($item['author_avatar']) ?>" alt="" width="40" height="40"><?php endif; ?>
<div><a href="<?= e(url('author',['id'=>$item['author_id']])) ?>"><?= e($item['author']) ?></a><div><?= e(stamp($item['publish_at'])) ?> · <?= number_format($item['views']) ?> lượt đọc</div></div></div>
<?php pro_article_tools($item); ?>
<div class="reading-extras" aria-label="Công cụ bài viết"><button type="button" data-focus-reading hidden aria-pressed="false" title="Ẩn thanh bên và nội dung phụ">Đọc tập trung</button><button type="button" data-print-article hidden title="In nội dung bài viết">In bài viết</button><button type="button" data-resume-reading hidden>Tiếp tục đọc</button></div>
<?php if($item['image']): ?><figure><?php cover($item,'article-photo',true); ?><figcaption>Ảnh minh họa<?= $item['credit']?' · '.e($item['credit']):'' ?></figcaption></figure><?php endif; ?>
<nav class="article-toc" data-article-toc aria-label="Mục lục" hidden><details open><summary>Trong bài viết</summary><ol></ol></details></nav>
<div class="body-text"><?= clean_body($item['body']) ?></div><?php render_article_video($item); ?>
<div class="tags"><?php foreach(all('SELECT t.* FROM tags t JOIN post_tags p ON p.tag_id=t.id WHERE p.post_id=?',[$item['id']]) as $tag): ?><a href="<?= e(url('browse',['tag'=>$tag['id']])) ?>">#<?= e($tag['name']) ?></a><?php endforeach; ?></div>
<?php require __DIR__.'/article-engagement.php'; ?>
<?php if($related=related_posts($item)): ?>
<section class="article-related" aria-labelledby="article-related-title">
    <div class="section-head"><h2 id="article-related-title">Bài viết liên quan</h2></div>
    <div class="news-grid"><?php foreach($related as $relatedPost) story($relatedPost); ?></div>
</section>
<?php endif; ?>
<?php pro_ad('article'); if($user) pro_flag_form('article',(int)$item['id']); ?>
<section class="comment-section" id="article-comments">
<?php $commentSort=get('csort')==='oldest'?'oldest':'newest';
$discussion=all("SELECT c.*,u.name,u.role,a.path avatar FROM comments c JOIN users u ON u.id=c.user_id LEFT JOIN user_avatars a ON a.user_id=u.id WHERE c.post_id=? AND c.status='visible' ORDER BY c.created_at ".($commentSort==='oldest'?'ASC':'DESC').",c.id",[$item['id']]);
$threads=[]; foreach($discussion as $comment) $threads[(int)$comment['parent_id']][]=$comment;
// Câu trả lời luôn đọc theo trình tự thời gian; chỉ các luồng gốc đổi theo lựa chọn sắp xếp.
foreach($threads as $parentKey=>&$list) if($parentKey) usort($list,fn($a,$b)=>[$a['created_at'],$a['id']]<=>[$b['created_at'],$b['id']]); unset($list); ?>
<div class="comment-head"><h2>Bình luận <span class="comment-total"><?= count($discussion) ?></span></h2>
<?php if($discussion): ?><nav class="comment-sort" aria-label="Sắp xếp bình luận"><?php foreach(['newest'=>'Mới nhất','oldest'=>'Cũ nhất'] as $key=>$label): ?><a href="<?= e(url('article',['id'=>$item['id'],'csort'=>$key])) ?>#article-comments" <?= $commentSort===$key?'aria-current="true"':'' ?>><?= e($label) ?></a><?php endforeach; ?></nav><?php endif; ?></div>
<?php if($user): ?><form method="post" id="comment-form" class="comment-composer"><?= csrf() ?><input type="hidden" name="action" value="comment"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input type="hidden" name="parent_id" value="">
<div class="comment-reply-banner" data-reply-banner hidden><span data-reply-info></span><button type="button" class="quiet" data-reply-clear>Hủy trả lời</button></div>
<label class="sr-only" for="comment-body">Nội dung bình luận</label><textarea id="comment-body" name="body" rows="3" maxlength="1500" required placeholder="Chia sẻ ý kiến của bạn về bài viết…" data-comment-body><?= e(post('body')) ?></textarea>
<div class="comment-composer-foot"><small data-comment-count>0/1500</small><span>Bình luận được kiểm duyệt trước khi hiển thị.</span><button>Gửi bình luận</button></div></form>
<?php else: ?><p class="comment-login"><a class="button" href="<?= e(url('login')) ?>">Đăng nhập để bình luận</a></p><?php endif; ?>
<?php if(!$discussion): ?><p class="meta">Chưa có bình luận công khai. Hãy là người đầu tiên chia sẻ ý kiến.</p><?php endif; ?>
<div class="comment-tree"><?php render_comment_thread($threads,0,1,$user); ?></div>
</section>
</article><?php newsroom_article_sidebar($item); ?></div>
<a href="#top" class="article-back-top" aria-label="Về đầu bài viết"><?= newsroom_icon('up') ?></a>
