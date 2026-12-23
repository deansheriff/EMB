<section class="page-hero">
    <div class="wrap">
        <p class="eyebrow">Our services</p>
        <h1 class="page-title mt-5">Fertility education &amp; consultations</h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-muted">Talk through a lab report, prepare questions for your clinic or explore a career in embryology. Choose a service to see what a session covers.</p>
        <div class="intro-links">
            <a class="button button-primary" href="<?= e(url('/appointment')) ?>"><?= site_icon('calendar') ?> Book a session</a>
            <a class="button button-secondary" href="<?= e(url('/clinics')) ?>">Find a clinic <?= site_icon('arrow') ?></a>
            <?php if (valid_selar_link((string) setting('selar_url'))): ?>
                <a class="text-link" href="<?= e(setting('selar_url')) ?>" target="_blank" rel="noopener noreferrer">Shop on Selar ↗</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($services): ?>
<section class="wrap section">
    <h2 class="section-heading mb-8">Explore our services</h2>
    <?php require BASE_PATH . '/views/partials/service-cards.php'; ?>
</section>
<?php endif; ?>

<section class="section bg-sage text-white">
    <div class="mx-auto grid max-w-content gap-12 px-5 lg:grid-cols-[.8fr_1.2fr] lg:px-6">
        <div>
            <p class="eyebrow !text-white/70">For science graduates</p>
            <h2 class="section-heading mt-4 text-white">STEM career mentorship & community</h2>
            <p class="mt-6 leading-8 text-white/75">Get practical advice on moving from a science degree to work in a fertility laboratory.</p>
            <a class="button mt-8 bg-white text-sage hover:bg-ivory" href="<?= e(url('/community')) ?>">Join the STEM community</a>
        </div>
        <div class="space-y-4">
            <?php foreach ([
                'Career Clarity Consultations (1-on-1)',
                'The Embryology Blueprint (Mentorship)',
                'Specialised Training Guidance',
                'Interview & CV Refinement for Scientists',
                'The “Pathfinders” Networking Group',
            ] as $index => $program): ?>
                <div class="flex items-center gap-5 rounded-2xl border border-white/20 bg-white/10 p-5">
                    <span class="text-sm font-bold text-white/60"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p class="font-display text-xl"><?= e($program) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
