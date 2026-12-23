<?php
$current = request_path();
$logo = MediaUploader::preferOriginal((string) setting('logo_path', ''));
$storeUrl = trim((string) setting('selar_url'));
$navItems = [
    '/' => 'Home', '/about' => 'About us', '/services' => 'Services',
    '/clinics' => 'Clinics', '/community' => 'Community', '/fiyff-foundation' => 'FIYFF',
    '/events' => 'Events', '/blog' => 'Blog',
];
?>
<div class="utility">
    <div class="wrap">
        <a href="tel:<?= e(preg_replace('/[^+0-9]/', '', (string) setting('phone'))) ?>"><?= site_icon('phone') ?><?= e(setting('phone')) ?></a>
        <a href="mailto:<?= e(setting('email')) ?>"><?= site_icon('mail') ?><?= e(setting('email')) ?></a>
        <span><?= site_icon('clock') ?><?= e(setting('opening_hours')) ?></span>
        <?php if (valid_selar_link($storeUrl)): ?><a href="<?= e($storeUrl) ?>" target="_blank" rel="noopener noreferrer">Shop on Selar ↗</a><?php endif; ?>
        <a href="<?= e(url('/contact')) ?>">Contact us <?= site_icon('arrow') ?></a>
    </div>
</div>
<header class="site-header" data-header>
    <div class="wrap masthead">
        <a href="<?= e(url('/')) ?>" class="brand" aria-label="<?= e(setting('site_name', 'Emb Chronicles')) ?> home">
            <?php if ($logo): ?>
                <img src="<?= e(media_url($logo)) ?>" alt="<?= e(setting('site_name')) ?>" class="h-11 w-auto max-w-[150px] object-contain sm:h-12 sm:max-w-[200px]">
            <?php else: ?>
                <svg viewBox="0 0 50 48" width="48" height="46" fill="none" aria-hidden="true">
                    <path d="M25 44C1 29 -4 10 11 8c6-1 10 4 14 10 4-6 8-11 14-10 15 2 10 21-14 36Z" stroke="currentColor" stroke-width="3.4"/>
                    <circle cx="25" cy="5" r="4.5" fill="currentColor"/>
                    <path d="M10 17q12 2 15 17 3-15 15-17-8 4-15 25-7-21-15-25Z" fill="currentColor"/>
                </svg>
                <span><?= e(setting('site_name') === 'Emb Chronicles' ? 'EMB Chronicles' : setting('site_name')) ?><small class="hidden min-w-0 sm:block"><?= e(setting('tagline')) ?></small></span>
            <?php endif; ?>
        </a>
        <nav id="site-nav" class="site-nav" aria-label="Primary navigation">
            <?php foreach ($navItems as $href => $label): ?>
                <?php $active = $current === $href || str_starts_with($current, $href . '/'); ?>
                <a href="<?= e(url($href)) ?>" <?= $active ? 'class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="lg:hidden" href="<?= e(url('/contact')) ?>">Contact us</a>
            <?php if (valid_selar_link($storeUrl)): ?><a class="lg:hidden" href="<?= e($storeUrl) ?>" target="_blank" rel="noopener noreferrer">Shop on Selar ↗</a><?php endif; ?>
        </nav>
        <a href="<?= e(url('/appointment')) ?>" class="button button-primary book"><?= site_icon('calendar') ?>Book a session</a>
        <button type="button" class="icon-button lg:hidden" data-menu-button aria-controls="site-nav" aria-expanded="false" aria-label="Open navigation">☰</button>
    </div>
</header>
