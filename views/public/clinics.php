<?php
$filtered = $search !== '' || $city !== '' || $serviceName !== '';
$servicesOf = static fn (array $facility): array => array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $facility['services']))));
$spotlight = $filtered ? [] : array_filter($clinics, static fn (array $facility): bool => (bool) $facility['featured']);
$others = array_diff_key($clinics, $spotlight);
?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title">Clinics and hospitals</h1>
        <p class="lead">Explore services, get directions and contact a facility directly.</p>
        <form class="directory-search" action="<?= e(url('/clinics')) ?>" method="get">
            <label for="facility-search" class="sr-only">Search by name, location or service</label>
            <input id="facility-search" type="search" name="q" maxlength="120" class="form-control" value="<?= e($search) ?>" placeholder="Name, location or service">
            <select class="form-control" aria-label="Filter by city" name="city">
                <option value="">All cities</option>
                <?php foreach ($cities as $option): ?><option <?= $city === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?>
            </select>
            <select class="form-control" aria-label="Filter by service" name="service">
                <option value="">All services</option>
                <?php foreach ($serviceOptions as $option): ?><option <?= $serviceName === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?>
            </select>
            <button class="button button-primary">Search</button>
        </form>
    </div>
</section>

<?php foreach ($spotlight as $facility): ?>
    <?php $line = trim((string) ($facility['helpline'] ?: $facility['phone'])); ?>
    <section class="wrap band ruled">
        <article class="split mt-0 <?= $facility['image_path'] ? '' : 'no-photo' ?>">
            <?php if ($facility['image_path']): ?><div class="frame arc-tr"><img src="<?= e(media_url($facility['image_path'])) ?>" <?= image_sources($facility['image_path']) ?> alt="<?= e($facility['image_alt']) ?>"></div><?php endif; ?>
            <div>
                <p class="kicker">Featured in <?= e(date('F')) ?></p>
                <h2 class="section-heading"><?= e($facility['name']) ?></h2>
                <p class="mt-2 font-medium text-muted"><?= e($facility['city']) ?></p>
                <p class="mt-4 text-muted"><?= e(excerpt($facility['description'], 220)) ?></p>
                <div class="intro-links">
                    <a class="button button-primary" href="<?= e(url('/clinics/' . $facility['slug'])) ?>">View clinic profile</a>
                    <?php if ($line !== ''): ?><a class="phone-link" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $line)) ?>"><?= site_icon('phone') ?><?= e($line) ?></a><?php endif; ?>
                </div>
            </div>
        </article>
    </section>
<?php endforeach; ?>

<?php if ($others || !$spotlight): ?>
<section class="wrap band ruled">
    <?php if ($filtered): ?>
        <h2 class="section-heading"><?= count($clinics) ?> <?= count($clinics) === 1 ? 'facility' : 'facilities' ?> found</h2>
        <p class="mt-3 text-muted">For “<?= e(implode(' · ', array_filter([$search, $city, $serviceName]))) ?>”. <a class="plain-link" href="<?= e(url('/clinics')) ?>">Clear search</a></p>
    <?php elseif ($others): ?>
        <h2 class="section-heading"><?= $spotlight ? 'More facilities' : 'All facilities' ?></h2>
    <?php endif; ?>
    <?php if ($others): ?>
        <?php $photos = count(array_filter(array_column($others, 'image_path'))) * 2 >= count($others); ?>
        <div class="facility-list <?= $photos ? 'with-photos' : '' ?>">
            <?php foreach ($others as $facility): ?>
                <article>
                    <?php if ($photos): ?><div class="frame"><?php if ($facility['image_path']): ?><img src="<?= e(media_url($facility['image_path'])) ?>" <?= image_sources($facility['image_path'], '200px') ?> alt="<?= e($facility['image_alt']) ?>" loading="lazy"><?php endif; ?></div><?php endif; ?>
                    <div>
                        <h3><?= e($facility['name']) ?></h3>
                        <p><?= e($facility['city']) ?></p>
                        <p><?= e(implode(', ', array_slice($servicesOf($facility), 0, 3))) ?></p>
                        <a class="plain-link" href="<?= e(url('/clinics/' . $facility['slug'])) ?>" aria-label="View clinic profile: <?= e($facility['name']) ?>">View clinic profile</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <?php if (!$filtered): ?><h2 class="section-heading">Listings are coming soon</h2><?php endif; ?>
        <p class="lead"><?= $filtered ? 'Try another city or service, or ask our team for help.' : 'Contact us for strategic clinic guidance in the meantime.' ?></p>
        <div class="intro-links"><a class="button button-outline" href="<?= e(url('/contact')) ?>">Contact the team</a></div>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="wrap closing-strip">
    <div>
        <h2 class="section-heading">Run a clinic or hospital?</h2>
        <p>Ask about being featured on EMB Chronicles.</p>
    </div>
    <a class="button button-outline" href="<?= e(url('/contact')) ?>">Contact us</a>
</section>
<?php if ($clinics): ?><p class="wrap small-print band-end">Featured listings may be promotional. Contact each facility to confirm services, availability and fees.</p><?php endif; ?>
