<?php $adminError = $adminError ?? false; ?>
<section class="wrap page-head">
    <div class="reading centred">
        <p class="kicker">404</p>
        <h1 class="page-title">We could not find that page</h1>
        <p class="lead">The address may be wrong, or the page may have moved.</p>
        <?php if ($adminError): ?>
            <a class="button button-primary mt-8" href="<?= e(url('/admin')) ?>">Return to dashboard</a>
        <?php else: ?>
            <div class="intro-links"><a class="button button-primary" href="<?= e(url('/')) ?>">Go to the homepage</a></div>
            <nav class="service-rows link-rows" aria-label="Helpful links">
                <?php foreach (['/services' => 'Browse services', '/clinics' => 'Find a clinic', '/events' => 'View events', '/contact' => 'Contact us'] as $href => $label): ?>
                    <a href="<?= e(url($href)) ?>"><strong><?= e($label) ?></strong><?= site_icon('arrow') ?></a>
                <?php endforeach; ?>
            </nav>
            <?php if (!empty($statusUrl)): ?><p class="small-print"><?= e($statusMessage ?? '') ?> <a class="plain-link" href="<?= e($statusUrl) ?>" target="_blank" rel="noopener">View status page</a></p><?php endif; ?>
        <?php endif; ?>
    </div>
</section>
