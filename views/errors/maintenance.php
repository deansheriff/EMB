<?php $whatsapp = trim((string) setting('whatsapp')); ?>
<section class="wrap page-head">
    <div class="reading">
        <h1 class="page-title"><?= e($title) ?></h1>
        <p class="lead"><?= e($maintenanceMessage) ?></p>
        <?php if ($maintenanceEndAt): ?><p class="lead"><strong>Expected back <?= e(format_date($maintenanceEndAt, 'j F Y, g:i A')) ?></strong></p><?php endif; ?>
        <div class="intro-links">
            <?php if ($whatsapp !== ''): ?><a class="button button-primary" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a><?php endif; ?>
            <a class="button button-outline" href="<?= e(url(request_path())) ?>">Try again</a>
        </div>
        <p class="mt-8 text-muted"><?= e(setting('phone')) ?><br><?= e(setting('email')) ?></p>
        <?php if ($statusUrl): ?><p class="small-print"><?= e($statusMessage) ?> <a class="plain-link" href="<?= e($statusUrl) ?>" target="_blank" rel="noopener">Status updates</a></p><?php endif; ?>
    </div>
</section>
