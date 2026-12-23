<div class="clinic-grid">
    <?php foreach ($clinics as $facility): ?>
        <article class="facility">
            <?php if ($facility['image_path']): ?>
                <img src="<?= e(media_url($facility['image_path'])) ?>" <?= image_sources($facility['image_path']) ?> alt="<?= e($facility['image_alt']) ?>" loading="lazy">
            <?php endif; ?>
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="location"><?= site_icon('pin') ?><?= e($facility['city']) ?></span>
                    <?php if ($facility['featured']): ?><span class="chip">Featured in <?= e(date('F')) ?></span><?php endif; ?>
                </div>
                <h2 class="mt-4 font-display text-3xl text-wine"><?= e($facility['name']) ?></h2>
                <p class="mt-3 leading-7 text-muted"><?= e(excerpt($facility['description'], 190)) ?></p>
                <a class="text-link mt-6" href="<?= e(url('/clinics/' . $facility['slug'])) ?>">View clinic details <?= site_icon('arrow') ?></a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
