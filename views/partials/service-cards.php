<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($services as $service): ?>
        <a class="service-card flex flex-col" href="<?= e(url('/services/' . $service['slug'])) ?>">
            <?php if ($service['cover_image']): ?><img src="<?= e(media_url($service['cover_image'])) ?>" <?= image_sources($service['cover_image']) ?> alt="<?= e($service['cover_alt']) ?>" class="aspect-[4/3] w-full object-cover" loading="lazy"><?php endif; ?>
            <div class="flex flex-1 flex-col items-start p-6">
                <h3 class="font-display text-3xl text-wine"><?= e($service['title']) ?></h3>
                <p class="mt-3 leading-7 text-muted"><?= e($service['excerpt']) ?></p>
                <span class="text-link mt-auto pt-5">Explore service <?= site_icon('arrow') ?></span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
