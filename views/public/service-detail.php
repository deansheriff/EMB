<?php $bookingUrl = url('/appointment?service=' . rawurlencode($service['title'])); ?>
<section class="page-head">
    <div class="wrap <?= $service['cover_image'] ? 'hero-split' : '' ?>">
        <div>
            <nav class="breadcrumb" aria-label="Breadcrumb"><a href="<?= e(url('/services')) ?>">Services</a><span>/</span><span><?= e($service['title']) ?></span></nav>
            <h1 class="page-title"><?= e($service['title']) ?></h1>
            <p class="lead"><?= e($service['excerpt']) ?></p>
            <div class="intro-links"><a class="button button-primary" href="<?= e($bookingUrl) ?>">Book this session</a></div>
        </div>
        <?php if ($service['cover_image']): ?><div class="frame arc-tl"><img src="<?= e(media_url($service['cover_image'])) ?>" <?= image_sources($service['cover_image']) ?> alt="<?= e($service['cover_alt']) ?>"></div><?php endif; ?>
    </div>
</section>

<section class="wrap band ruled with-aside">
    <article class="prose-warm prose-large"><?= safe_html($service['description']) ?></article>
    <aside class="quiet-panel">
        <dl class="facts">
            <?php if ($session): ?><div><dt>Fee</dt><dd><?= $session['price'] ? e(format_money((int) $session['price'], $session['currency'])) : 'No fee' ?></dd></div><?php endif; ?>
            <div><dt>Format</dt><dd>Private consultation</dd></div>
            <div><dt>Location</dt><dd>Online or as arranged</dd></div>
            <div><dt>Best for</dt><dd>Questions, reports, clinic preparation</dd></div>
        </dl>
        <a class="button button-primary mt-6 w-full" href="<?= e($bookingUrl) ?>">Book now</a>
        <p class="small-print">This service provides education and guidance. It does not replace diagnosis or treatment from a licensed medical team.</p>
    </aside>
</section>

<?php if ($gallery): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Session gallery</h2>
    <div class="photo-grid">
        <?php foreach ($gallery as $item): ?><div class="frame"><img src="<?= e(media_url($item['image_path'])) ?>" <?= image_sources($item['image_path']) ?> alt="<?= e($item['alt_text']) ?>" loading="lazy"></div><?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Related support</h2>
    <div class="service-rows">
        <?php foreach ($related as $item): ?>
            <a href="<?= e(url('/services/' . $item['slug'])) ?>"><strong><?= e($item['title']) ?></strong><span><?= e($item['excerpt']) ?></span><?= site_icon('arrow') ?></a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
