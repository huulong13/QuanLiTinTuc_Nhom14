<?php
$socialSettings=settings();
?>
<section class="home-follow" aria-labelledby="home-follow-title">
    <h2 id="home-follow-title">THEO DÕI CHÚNG TÔI</h2>
    <div class="home-follow-list">
    <?php foreach (['facebook','instagram','youtube','tiktok'] as $network):
        $name=NETWORKS[$network][0];
        $link=trim($socialSettings[$network]??'');
        $active=filter_var($link,FILTER_VALIDATE_URL) && str_starts_with(strtolower($link),'https://');
        $tag=$active?'a':'div';
    ?>
        <<?= $tag ?> class="home-follow-bar home-follow-<?= e($network) ?>"<?php if ($active): ?> href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer"<?php else: ?> title="Chưa cấu hình liên kết"<?php endif; ?>>
            <span class="home-follow-icon"><img src="assets/social/<?= e($network) ?>.svg" alt="" width="24" height="24"></span>
            <span class="home-follow-name"><?= e($name) ?></span>
        </<?= $tag ?>>
    <?php endforeach; ?>
    </div>
</section>
