<?php
$current = request_path();
$logo = MediaUploader::preferOriginal(available_photo((string) setting('logo_path', '')));
$storeUrl = trim((string) setting('selar_url'));
$navItems = ['/about'=>'About', '/services'=>'Services', '/clinics'=>'Clinics', '/fiyff-foundation'=>'Foundation', '/community'=>'Community', '/events'=>'Events', '/blog'=>'Blog'];
$activeLink = static fn(string $href): bool => $current === $href || str_starts_with($current, $href . '/');
?>
<header class="site-header" data-header>
    <div class="wrap masthead">
        <a href="<?= e(url('/')) ?>" class="brand" aria-label="<?= e(setting('site_name', 'EMB Chronicles')) ?> home">
            <?php if ($logo): ?>
                <img src="<?= e(media_url($logo)) ?>" alt="<?= e(setting('site_name')) ?>" class="h-11 w-auto max-w-[150px] object-contain sm:h-12 sm:max-w-[200px]">
            <?php else: ?>
                <span class="brand-dot hidden min-w-0 sm:block" aria-hidden="true"></span>
                <span title="<?= e(setting('tagline')) ?>"><?= e(setting('site_name') === 'Emb Chronicles' ? 'EMB Chronicles' : setting('site_name')) ?></span>
            <?php endif; ?>
        </a>
        <?php if (empty($minimal)): ?>
        <nav id="site-nav" class="site-nav" aria-label="Primary navigation">
            <?php foreach ($navItems as $href => $label): ?>
                <a href="<?= e(url($href)) ?>" <?= $activeLink($href) ? 'class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php if (valid_selar_link($storeUrl)): ?><a href="<?= e($storeUrl) ?>" target="_blank" rel="noopener noreferrer">Shop<span class="sr-only"> (opens our Selar store)</span></a><?php endif; ?>
            <a class="lg:hidden" href="<?= e(url('/testimonials')) ?>">Testimonials</a>
            <a class="lg:hidden" href="<?= e(url('/contact')) ?>">Contact</a>
        </nav>
        <a href="<?= e(url('/appointment')) ?>" class="button button-primary book">Book a session</a>
        <button type="button" class="icon-button lg:hidden" data-menu-button aria-controls="site-nav" aria-expanded="false" aria-label="Open navigation"><?= site_icon('menu') ?><?= site_icon('close') ?></button>
        <?php endif; ?>
    </div>
</header>
