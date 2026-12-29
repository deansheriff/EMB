<?php $mission = page_section('fiyff', 'mission'); ?>
<section class="page-head">
    <div class="wrap">
        <?php if (!empty($mission['eyebrow'])): ?><p class="kicker"><?= e($mission['eyebrow']) ?></p><?php endif; ?>
        <h1 class="page-title"><?= e($mission['heading'] ?? 'Making the path to parenthood more supported') ?></h1>
        <div class="lead"><?= safe_html(page_content('fiyff', 'mission')) ?></div>
        <div class="intro-links">
            <?php if ($grant): ?><a class="button button-primary" href="#grant">See the support grant</a><?php endif; ?>
            <a class="button button-outline" href="<?= e(url('/contact')) ?>">Partner with us</a>
        </div>
    </div>
</section>
<?php if (!empty($mission['image_path'])): ?>
    <div class="wrap"><div class="frame wide arc-tr"><img src="<?= e(media_url($mission['image_path'])) ?>" <?= image_sources($mission['image_path'], '95vw') ?> alt="<?= e($mission['image_alt']) ?>"></div></div>
<?php endif; ?>

<section class="wrap band">
    <h2 class="section-heading">What we do</h2>
    <div class="divided">
        <?php foreach ([
            ['Awareness', 'Plain-language fertility education and open conversations that reduce stigma.'],
            ['Advocacy', 'Helping individuals and couples approach care with stronger questions and more confidence.'],
            ['Financial grants', 'Structured, transparent support for eligible applicants.'],
        ] as [$heading, $text]): ?>
            <div><h3><?= e($heading) ?></h3><p><?= e($text) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($grant): ?>
<section class="wrap" id="grant">
    <div class="foundation-panel arc-end">
        <div>
            <h2 class="section-heading"><?= e($grant['title']) ?></h2>
            <p class="panel-statement"><?= e($grant['excerpt']) ?></p>
            <div class="intro-links"><a class="button button-dark" href="<?= e(url('/events/' . $grant['slug'])) ?>">Read the eligibility</a></div>
        </div>
        <?php if ($grant['cover_image']): ?>
            <div class="frame"><img src="<?= e(media_url($grant['cover_image'])) ?>" <?= image_sources($grant['cover_image']) ?> alt="<?= e($grant['cover_alt']) ?>" loading="lazy"></div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="wrap band">
    <h2 class="section-heading">How applications work</h2>
    <ol class="divided">
        <?php foreach ([
            ['Read', 'Review eligibility, timeline and privacy information.'],
            ['Prepare', 'Gather the information requested before starting the form.'],
            ['Submit', 'Send one complete application and keep your reference code.'],
            ['Review', 'The team assesses applications privately and communicates decisions.'],
        ] as $index => [$heading, $text]): ?>
            <li><h3><span><?= $index + 1 ?></span> <?= e($heading) ?></h3><p><?= e($text) ?></p></li>
        <?php endforeach; ?>
    </ol>
</section>

<?php if ($work): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Our work so far</h2>
    <div class="service-rows dated">
        <?php foreach ($work as $item): ?>
            <a href="<?= e(url('/events/' . $item['slug'])) ?>"><time datetime="<?= e(format_date($item['event_date'], 'Y-m-d')) ?>"><?= e(format_date($item['event_date'], 'F Y')) ?></time><strong><?= e($item['title']) ?></strong><span><?= e($item['excerpt']) ?></span><?= site_icon('arrow') ?></a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="wrap band ruled">
    <h2 class="section-heading">Before you apply</h2>
    <div class="questions" data-accordion>
        <?php foreach ([
            ['Does eligibility guarantee selection?', 'No. Eligibility allows an application to be reviewed; it does not guarantee an award.'],
            ['How is submitted information handled?', 'Application data is restricted to authorised administrators and used for review, communication and program administration.'],
            ['Can I apply more than once?', 'Submit one complete application for each grant cycle unless the published grant information says otherwise.'],
        ] as $index => [$question, $answer]): ?>
            <div>
                <button class="accordion-trigger" aria-expanded="<?= $index ? 'false' : 'true' ?>"><?= e($question) ?><span aria-hidden="true"><?= $index ? '+' : '−' ?></span></button>
                <div class="accordion-panel"<?= $index ? ' hidden' : '' ?>><p><?= e($answer) ?></p></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="wrap closing-strip">
    <div>
        <h2 class="section-heading">Support the foundation’s work</h2>
        <p>Clinics, companies and individuals can partner with FIYFF.</p>
    </div>
    <a class="button button-primary" href="<?= e(url('/contact')) ?>">Contact us</a>
</section>
