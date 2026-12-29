<?php
$intro = page_section('services', 'intro');
$stem = page_section('community', 'stem');
?>
<section class="page-head">
    <div class="wrap <?= !empty($intro['image_path']) ? 'hero-split' : '' ?>">
        <div>
            <?php if (!empty($intro['eyebrow'])): ?><p class="kicker"><?= e($intro['eyebrow']) ?></p><?php endif; ?>
            <h1 class="page-title"><?= e($intro['heading'] ?? 'How we support your journey') ?></h1>
            <div class="lead"><?= safe_html($intro['content'] ?? '') ?></div>
            <div class="intro-links">
                <a class="button button-primary" href="<?= e(editorial_link(($intro['link_url'] ?? '') ?: '/appointment')) ?>"><?= e(($intro['link_label'] ?? '') ?: 'Book a session') ?></a>
                <a class="plain-link" href="<?= e(url('/clinics')) ?>">Find a clinic</a>
            </div>
        </div>
        <?php if (!empty($intro['image_path'])): ?>
            <div class="frame arc-bl"><img src="<?= e(media_url($intro['image_path'])) ?>" <?= image_sources($intro['image_path']) ?> alt="<?= e($intro['image_alt']) ?>"></div>
        <?php endif; ?>
    </div>
</section>

<?php if ($appointmentTypes): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Book a personal session</h2>
    <div class="session-rows">
        <?php foreach ($appointmentTypes as $type): ?>
            <div>
                <h3><?= e($type['name']) ?></h3>
                <p><?= e($type['description']) ?></p>
                <strong><?= (int) $type['price'] ? e(format_money((int) $type['price'], $type['currency'])) : 'No fee' ?></strong>
                <a class="button button-primary" href="<?= e(url('/appointment?service=' . rawurlencode($type['name']))) ?>" aria-label="Book <?= e($type['name']) ?>">Book</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($services): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">What we can help with</h2>
    <div class="topic-grid">
        <?php foreach ($services as $service): ?>
            <a href="<?= e(url('/services/' . $service['slug'])) ?>">
                <h3><?= e($service['title']) ?> <?= site_icon('arrow') ?></h3>
                <p><?= e($service['excerpt']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="wrap">
    <div class="foundation-panel">
        <div>
            <h2 class="section-heading">STEM career mentorship and community</h2>
            <p class="mt-5">Your degree is not a dead end; it is a foundation. We bridge academic theory and clinical practice in Assisted Reproductive Technology.</p>
            <ul class="plain-list">
                <?php foreach (['Career Clarity Consultations', 'The Embryology Blueprint', 'Specialised Training Guidance', 'Interview and CV Refinement', 'The Pathfinders Network'] as $program): ?>
                    <li><?= e($program) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="intro-links"><a class="button button-dark" href="<?= e(url('/community')) ?>">Join the STEM community</a></div>
        </div>
        <?php if (!empty($stem['image_path'])): ?>
            <div class="frame"><img src="<?= e(media_url($stem['image_path'])) ?>" <?= image_sources($stem['image_path']) ?> alt="<?= e($stem['image_alt']) ?>" loading="lazy"></div>
        <?php endif; ?>
    </div>
    <p class="small-print band-end">Sessions provide education and guidance. They do not replace a licensed clinician.</p>
</section>
