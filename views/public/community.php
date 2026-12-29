<?php
$vision = page_section('community', 'vision');
$groups = array_values(array_filter([page_section('community', 'ttc'), page_section('community', 'stem')]));
$whatsapp = trim((string) setting('whatsapp'));
?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title wide">Find clarity. Build confidence. Move forward together.</h1>
        <p class="lead">Two connected communities: one for people navigating fertility, and one for science graduates building careers in reproductive medicine.</p>
    </div>
</section>

<?php if ($groups): ?>
<section class="wrap pair">
    <?php foreach ($groups as $index => $group): ?>
        <article>
            <?php if ($group['image_path']): ?>
                <div class="frame <?= $index ? 'arc-tr' : 'arc-tl' ?>"><img src="<?= e(media_url($group['image_path'])) ?>" <?= image_sources($group['image_path']) ?> alt="<?= e($group['image_alt']) ?>"></div>
            <?php endif; ?>
            <?php if ($group['eyebrow']): ?><p class="kicker"><?= e($group['eyebrow']) ?></p><?php endif; ?>
            <h2 class="split-title"><?= e($group['heading']) ?></h2>
            <div class="prose-warm mt-4"><?= safe_html($group['content']) ?></div>
            <?php $target = editorial_link($group['link_url'] ?: ($whatsapp ?: '/contact')); ?>
            <a class="button <?= $index ? 'button-outline' : 'button-primary' ?> mt-6" href="<?= e($target) ?>"><?= e($group['link_label'] ?: 'Find out more') ?></a>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<section class="wrap band">
    <dl class="divided">
        <?php if ((int) setting('stats_members') > 0): ?>
            <div><dd class="stat"><?= number_format((int) setting('stats_members')) ?>+</dd><dt>Community members</dt></div>
        <?php endif; ?>
        <div><dd class="stat">Dozens</dd><dt>Graduates mentored into assisted reproduction</dt></div>
        <div><dd class="stat">4 years</dd><dt>Clinical expertise</dt></div>
    </dl>
</section>

<?php if ($vision): ?>
<section class="wrap band ruled with-aside">
    <div>
        <?php if ($vision['eyebrow']): ?><p class="kicker"><?= e($vision['eyebrow']) ?></p><?php endif; ?>
        <h2 class="section-heading"><?= e($vision['heading'] ?: 'Careers in reproductive medicine') ?></h2>
        <div class="prose-warm quoted"><?= safe_html($vision['content']) ?></div>
    </div>
    <aside class="outline-panel">
        <h3 class="split-title">Who is this for?</h3>
        <ul class="ticks">
            <?php foreach ([
                'Graduates in Biology, Microbiology, Biochemistry or related life sciences',
                'Graduates exploring the clinical or laboratory side of reproductive medicine',
                'Early-career scientists moving into Embryology or Andrology',
                'Anyone who wants a mentor who has walked a similar path',
            ] as $item): ?><li><?= site_icon('check') ?><?= e($item) ?></li><?php endforeach; ?>
        </ul>
    </aside>
</section>
<?php endif; ?>

<section id="stem-path" class="wrap band ruled">
    <h2 class="section-heading">Build your path in Assisted Reproductive Technology (ART)</h2>
    <div class="service-rows">
        <?php foreach ([
            ['Career Clarity Consultations', 'A personal review of your academic background and a practical roadmap toward ART or aligned STEM fields.'],
            ['The Embryology Blueprint', 'Mentorship on daily laboratory life, technical expectations and the soft skills fertility clinics need.'],
            ['Specialised Training Guidance', 'Direction toward reputable postgraduate programs and certifications that strengthen your profile.'],
            ['Interview and CV Refinement', 'Present laboratory skills, research experience and scientific interests with greater clarity.'],
            ['The Pathfinders Network', 'Share resources, discuss opportunities and learn from people already navigating the journey.'],
        ] as [$heading, $text]): ?>
            <div><strong><?= e($heading) ?></strong><span><?= e($text) ?></span></div>
        <?php endforeach; ?>
    </div>
    <a class="plain-link mt-8" href="<?= e(url('/appointment')) ?>">Book a career consultation</a>
</section>

<?php if ($whatsapp !== ''): ?>
<section class="wrap band-end">
    <div class="foundation-panel panel-row">
        <div>
            <h2 class="section-heading">Join us on WhatsApp</h2>
            <p class="mt-4">Introduce yourself and we will point you to the right group.</p>
        </div>
        <a class="button button-dark" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">Join our WhatsApp community</a>
    </div>
</section>
<?php endif; ?>
