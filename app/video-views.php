<?php
function video_card(array $item,bool $lead=false): void {
    $url=url('watch',['id'=>$item['id']]);$poster=video_poster($item); ?>
<article class="video-card <?= $lead?'video-lead':'' ?>">
<a class="video-thumb" href="<?= e($url) ?>" aria-label="Xem video: <?= e($item['title']) ?>">
<?php if($poster): ?><img src="<?= e($poster) ?>" alt="" loading="lazy" decoding="async" data-video-poster><?php endif; ?>
<span class="video-play-icon" aria-hidden="true"><?= newsroom_icon('play') ?></span>
<?php if($item['duration']): ?><span class="video-duration"><?= e(video_duration((int)$item['duration'])) ?></span><?php endif; ?></a>
<div class="video-card-copy"><span class="kicker"><?= e($item['category']) ?></span><h3><a href="<?= e($url) ?>"><?= e($item['title']) ?></a></h3>
<p class="meta"><?= number_format((int)$item['views']) ?> lượt xem<?php if(!empty($item['publish_at'])): ?> · <?= e(stamp($item['publish_at'])) ?><?php endif; ?></p></div></article><?php
}
function video_home(): void {
    $items=public_videos(order:'v.featured DESC,v.publish_at DESC',limit:'5');
    if(!$items) return; ?>
<section class="video-home" aria-label="Video">
<?php section_title('VIDEO',url('video')); ?>
<div class="video-home-grid"><?php video_card($items[0],true); ?>
<?php if(count($items)>1): ?><div class="video-side-grid"><?php foreach(array_slice($items,1) as $item) video_card($item); ?></div><?php endif; ?></div>
</section><?php
}
function render_video_player(array $video,bool $count=true): void {
    global $config;
    $poster=video_poster($video);
    $base=parse_url($config['base_url']);
    $origin=$base['scheme'].'://'.$base['host'].(isset($base['port'])?':'.$base['port']:'');
    $embed='https://www.youtube-nocookie.com/embed/'.$video['asset'].'?'.http_build_query(['enablejsapi'=>1,'autoplay'=>0,'playsinline'=>1,'origin'=>$origin]);
    ?><div class="video-player-box" data-video-player data-video-id="<?= (int)$video['id'] ?>" data-video-ticket="<?= $count?e(video_play_ticket((int)$video['id'])):'' ?>" <?= $count?'data-video-csrf="'.e(token()).'"':'' ?>>
    <?php if($video['source']==='upload'): ?><video controls preload="metadata" playsinline <?= $poster?'poster="'.e($poster).'"':'' ?> aria-label="<?= e($video['title']) ?>">
    <source src="video-file.php?id=<?= (int)$video['id'] ?>" type="<?= str_ends_with($video['asset'],'.webm')?'video/webm':'video/mp4' ?>">
    <a href="video-file.php?id=<?= (int)$video['id'] ?>">Mở tệp video</a>
    </video><?php else: ?>
    <button type="button" class="youtube-launch" data-youtube-embed="<?= e($embed) ?>" data-video-title="<?= e($video['title']) ?>">
    <?php if($poster): ?><img src="<?= e($poster) ?>" alt="" loading="lazy" data-video-poster><?php endif; ?>
    <span class="video-play-icon" aria-hidden="true"><?= newsroom_icon('play') ?></span><span class="youtube-label">Mở trình phát YouTube</span></button>
    <?php endif; ?></div>
    <?php if($video['source']==='youtube'): ?><p class="meta"><a href="<?= e('https://www.youtube.com/watch?v='.$video['asset']) ?>" rel="noopener noreferrer" target="_blank">Mở video trên YouTube ↗</a></p><?php endif; ?>
    <?php
}
function render_article_video(array $post): void {
    $videos=public_videos('EXISTS(SELECT 1 FROM article_videos a WHERE a.post_id=? AND a.video_id=v.id)',[$post['id']],limit:'12');
    if(!$videos) return; ?>
<section class="article-videos" aria-label="Video trong bài viết"><h2>Video trong bài</h2>
<?php foreach($videos as $v): ?><figure><?php render_video_player($v); ?><figcaption><a href="<?= e(url('watch',['id'=>$v['id']])) ?>"><?= e($v['title']) ?></a></figcaption></figure><?php endforeach; ?>
</section><?php
}
function search_video_preview(string $query): void {
    if ($query==='') return;
    $like=like_pattern($query);
    $items=public_videos("(v.title LIKE ? ESCAPE '!' OR v.description LIKE ? ESCAPE '!')",[$like,$like],limit:'4');
    section_title('Kết quả video',url('video',['q'=>$query]));
    if(!$items) { ?><p class="meta">Không có video phù hợp.</p><?php return; }
    ?><div class="video-list-grid video-search-preview"><?php foreach($items as $v) video_card($v); ?></div><?php
}
