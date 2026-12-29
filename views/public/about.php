<?php
$aboutIntro = page_section('about', 'intro');
$aboutGuide = page_section('about', 'guide');
?>
<section class="page-head">
    <div class="wrap <?= !empty($aboutIntro['image_path']) ? 'hero-split' : '' ?>">
        <div>
            <h1 class="page-title"><?= e(($aboutIntro['heading'] ?? '') ?: 'About EMB Chronicles') ?></h1>
            <p class="lead">Fertility information should create clarity, not more fear. We make complex science easier to understand while protecting space for the human experience behind every question.</p>
        </div>
        <?php if (!empty($aboutIntro['image_path'])): ?>
            <div class="frame arc-tl"><img src="<?= e(media_url($aboutIntro['image_path'])) ?>" <?= image_sources($aboutIntro['image_path']) ?> alt="<?= e($aboutIntro['image_alt']) ?>"></div>
        <?php endif; ?>
    </div>
</section>

<section class="wrap band ruled split text-split">
    <div>
        <?php if (!empty($aboutIntro['eyebrow'])): ?><p class="kicker"><?= e($aboutIntro['eyebrow']) ?></p><?php endif; ?>
        <h2 class="section-heading">A safe space between the clinic and the outside world</h2>
    </div>
    <div class="prose-warm prose-large"><?= safe_html(page_content('about', 'intro')) ?></div>
</section>

<?php if ($aboutGuide): ?>
<section class="wrap band ruled">
    <div class="split even top <?= $aboutGuide['image_path'] ? '' : 'no-photo' ?>">
        <?php if ($aboutGuide['image_path']): ?>
            <div class="frame feature arc-br"><img src="<?= e(media_url($aboutGuide['image_path'])) ?>" <?= image_sources($aboutGuide['image_path']) ?> alt="<?= e($aboutGuide['image_alt']) ?>" loading="lazy"></div>
        <?php endif; ?>
        <div>
            <?php if ($aboutGuide['eyebrow']): ?><p class="kicker"><?= e($aboutGuide['eyebrow']) ?></p><?php endif; ?>
            <h2 class="section-heading"><?= e($aboutGuide['heading'] ?: 'Meet Zubaida') ?></h2>
            <div class="prose-warm mt-6"><?= safe_html($aboutGuide['content']) ?></div>
            <a class="button button-primary mt-8" href="<?= e(editorial_link($aboutGuide['link_url'] ?: '/appointment')) ?>"><?= e($aboutGuide['link_label'] ?: 'Book a conversation') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="wrap band ruled">
    <h2 class="section-heading">What guides us</h2>
    <div class="service-rows">
        <?php foreach ([
            ['Clarity over complexity', 'Explain the science in language people can use.'],
            ['Compassion without judgment', 'Make space for questions, uncertainty and the whole person.'],
            ['Evidence with context', 'Connect information to the decisions and conversations ahead.'],
            ['Community that moves with you', 'Build support for fertility journeys and STEM careers.'],
        ] as [$heading, $text]): ?>
            <div><strong><?= e($heading) ?></strong><span><?= e($text) ?></span></div>
        <?php endforeach; ?>
    </div>
</section>

<section class="wrap">
    <div class="foundation-panel">
        <div>
            <h2 class="section-heading">Our NGO arm: the FIYFF Foundation</h2>
            <p class="mt-5">Awareness, advocacy and practical financial support for eligible couples.</p>
            <div class="intro-links"><a class="button button-dark" href="<?= e(url('/fiyff-foundation')) ?>">About the foundation</a></div>
        </div>
    </div>
</section>

<section class="wrap band text-center">
    <h2 class="section-heading">Education. Community. Practical support.</h2>
    <div class="intro-links justify-center">
        <a class="button button-primary" href="<?= e(url('/services')) ?>">Explore services</a>
        <a class="button button-outline" href="<?= e(url('/community')) ?>">Find your community</a>
    </div>
</section>
