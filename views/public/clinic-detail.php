<?php
$featured = $clinic['feature_month'] === date('Y-m-01');
$map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(implode(', ', [$clinic['name'], $clinic['address'], $clinic['city']]));
$tel = static fn (string $number): string => 'tel:' . preg_replace('/[^+0-9]/', '', $number);
$helpline = trim((string) $clinic['helpline']);
$phone = trim((string) $clinic['phone']);
$clinicServices = array_filter(array_map('trim', preg_split('/\R/u', (string) $clinic['services'])));
?>
<section class="page-head">
    <div class="wrap <?= $clinic['image_path'] ? 'hero-split halves' : '' ?>">
        <div>
            <a class="back-link" href="<?= e(url('/clinics')) ?>"><?= site_icon('back') ?> All clinics and hospitals</a>
            <h1 class="page-title"><?= e($clinic['name']) ?></h1>
            <p class="mt-4 text-lg font-medium text-muted"><?= $featured ? 'Featured clinic, ' . e(date('F Y')) . ' · ' : '' ?><?= e($clinic['city']) ?></p>
            <p class="lead whitespace-pre-line"><?= e($clinic['description']) ?></p>
            <div class="intro-links">
                <?php if ($helpline !== '' || $phone !== ''): ?><a class="button button-primary" href="<?= e($tel($helpline ?: $phone)) ?>"><?= $helpline !== '' ? 'Call helpline' : 'Call' ?>: <?= e($helpline ?: $phone) ?></a><?php endif; ?>
                <a class="button button-outline" href="<?= e($map) ?>" target="_blank" rel="noopener noreferrer">Get directions</a>
            </div>
        </div>
        <?php if ($clinic['image_path']): ?>
            <div class="frame arc-bl"><img src="<?= e(media_url($clinic['image_path'])) ?>" <?= image_sources($clinic['image_path']) ?> alt="<?= e($clinic['image_alt']) ?>"></div>
        <?php endif; ?>
    </div>
</section>

<section class="wrap" aria-label="Contact details">
    <dl class="divided contact-strip">
        <div><dt>Address</dt><dd><?= e($clinic['address']) ?>, <?= e($clinic['city']) ?></dd></div>
        <?php if ($helpline !== ''): ?><div><dt>Helpline</dt><dd><a href="<?= e($tel($helpline)) ?>"><?= e($helpline) ?></a></dd></div><?php endif; ?>
        <?php if ($phone !== '' && $phone !== $helpline): ?><div><dt>Phone</dt><dd><a href="<?= e($tel($phone)) ?>"><?= e($phone) ?></a></dd></div><?php endif; ?>
        <?php if ($clinic['email']): ?><div><dt>Email</dt><dd><a href="mailto:<?= e($clinic['email']) ?>"><?= e($clinic['email']) ?></a></dd></div><?php endif; ?>
        <?php if ($clinic['website_url']): ?><div><dt>Website</dt><dd><a class="plain-link" target="_blank" rel="noopener noreferrer" href="<?= e($clinic['website_url']) ?>">Visit website</a></dd></div><?php endif; ?>
    </dl>
</section>

<section class="wrap band split even top <?= $clinic['recommendations'] && $clinicServices ? '' : 'no-photo' ?>">
    <?php if ($clinicServices): ?>
    <div>
        <h2 class="section-heading">Available services</h2>
        <ul class="ticks lined">
            <?php foreach ($clinicServices as $service): ?><li><?= site_icon('check') ?><?= e($service) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    <?php if ($clinic['recommendations']): ?>
    <div>
        <h2 class="section-heading">Our recommendations</h2>
        <p class="lead whitespace-pre-line"><?= e($clinic['recommendations']) ?></p>
    </div>
    <?php endif; ?>
</section>

<section class="wrap">
    <div class="quiet-panel panel-row">
        <div>
            <h2 class="split-title">Not sure this clinic is right for you?</h2>
            <p class="mt-2">Talk it through with EMB Chronicles before you decide.</p>
        </div>
        <a class="button button-primary" href="<?= e(url('/appointment')) ?>">Book a session</a>
    </div>
    <p class="small-print band-end">This profile may be promotional. Please confirm services and fees directly with the facility.</p>
</section>
