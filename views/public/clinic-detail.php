<?php
$featured = $clinic['feature_month'] === date('Y-m-01');
$map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(implode(', ', [$clinic['name'], $clinic['address'], $clinic['city']]));
?>
<section class="page-hero">
    <div class="wrap grid items-center gap-10 <?= $clinic['image_path'] ? 'lg:grid-cols-2' : '' ?>">
        <div>
            <div class="mb-6"><a class="text-link" href="<?= e(url('/clinics')) ?>">← All clinics &amp; hospitals</a></div>
            <p class="eyebrow"><?= $featured ? e(date('F Y')) . ' feature · ' : '' ?><?= e($clinic['city']) ?></p>
            <h1 class="page-title mt-4"><?= e($clinic['name']) ?></h1>
            <p class="mt-5 max-w-3xl whitespace-pre-line text-lg leading-8 text-muted"><?= e($clinic['description']) ?></p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a class="button button-primary" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $clinic['phone'])) ?>"><?= site_icon('phone') ?> Call facility</a>
                <a class="button button-secondary" href="<?= e($map) ?>" target="_blank" rel="noopener noreferrer"><?= site_icon('pin') ?> Get directions</a>
            </div>
        </div>
        <?php if ($clinic['image_path']): ?>
            <img src="<?= e(media_url($clinic['image_path'])) ?>" <?= image_sources($clinic['image_path']) ?> class="profile-photo" alt="<?= e($clinic['image_alt']) ?>">
        <?php endif; ?>
    </div>
</section>
<section class="wrap section grid items-start gap-10 lg:grid-cols-[1fr_.8fr]">
    <div>
        <h2 class="section-heading">Available services</h2>
        <ul class="mt-6 divide-y divide-line border-y border-line">
            <?php foreach (preg_split('/\R/u', $clinic['services']) as $service): ?>
                <?php if (trim($service) !== ''): ?><li class="flex items-center gap-3 py-4"><span class="text-berry"><?= site_icon('check') ?></span><?= e($service) ?></li><?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <?php if ($clinic['recommendations']): ?>
            <h2 class="mt-10 font-display text-3xl text-wine">Before your visit</h2>
            <p class="mt-4 whitespace-pre-line leading-8 text-muted"><?= e($clinic['recommendations']) ?></p>
        <?php endif; ?>
        <p class="mt-8 text-sm leading-6 text-muted">This profile may be promotional. Please confirm services and fees directly with the facility.</p>
    </div>
    <aside class="rounded-2xl bg-blush p-7">
        <h2 class="font-display text-3xl text-wine">Contact &amp; location</h2>
        <address class="mt-6 space-y-5 not-italic">
            <p><?= e($clinic['address']) ?><br><?= e($clinic['city']) ?></p>
            <?php foreach (['phone'=>'Phone','helpline'=>'Helpline'] as $key=>$label): ?>
                <?php if ($clinic[$key]): ?><p><strong><?= $label ?></strong><br><a class="underline" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $clinic[$key])) ?>"><?= e($clinic[$key]) ?></a></p><?php endif; ?>
            <?php endforeach; ?>
            <?php if ($clinic['email']): ?><a class="block underline" href="mailto:<?= e($clinic['email']) ?>"><?= e($clinic['email']) ?></a><?php endif; ?>
            <?php if ($clinic['website_url']): ?><a class="text-link" target="_blank" rel="noopener noreferrer" href="<?= e($clinic['website_url']) ?>">Visit website ↗</a><?php endif; ?>
        </address>
    </aside>
</section>
