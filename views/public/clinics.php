<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Clinic directory</p>
        <h1 class="page-title mt-5">Clinics &amp; hospitals</h1>
        <p class="mt-5 max-w-2xl text-lg text-muted">Explore services, get directions and contact a facility directly. Each month we highlight selected facilities from the directory.</p>
        <form class="directory-search" action="<?= e(url('/clinics')) ?>" method="get">
            <label for="facility-search" class="sr-only">Search by name, location or service</label>
            <input id="facility-search" type="search" name="q" maxlength="120" class="form-control" value="<?= e($search) ?>" placeholder="Name, location or service">
            <button class="button button-primary">Search</button>
        </form>
    </div>
</section>
<section class="wrap section">
    <?php if ($search !== ''): ?>
        <div class="mb-6 flex flex-wrap justify-between gap-4">
            <p><?= count($clinics) ?> results for “<?= e($search) ?>”</p>
            <a class="text-link" href="<?= e(url('/clinics')) ?>">Clear search ×</a>
        </div>
    <?php endif; ?>
    <?php if ($clinics): ?>
        <?php require BASE_PATH . '/views/partials/clinic-cards.php'; ?>
        <p class="mt-8 text-sm text-muted">Featured listings may be promotional. Contact each facility to confirm services, availability and fees.</p>
    <?php else: ?>
        <div class="empty-state">
            <h2 class="font-display text-3xl text-wine"><?= $search === '' ? 'Our first profiles are coming soon' : 'No matching facilities' ?></h2>
            <p class="mt-3"><?= $search === '' ? 'Need help preparing questions for a clinic visit?' : 'Try another city or service, or ask our team for help.' ?></p>
            <a class="button button-secondary mt-6" href="<?= e(url('/contact')) ?>">Contact the team</a>
        </div>
    <?php endif; ?>
</section>
