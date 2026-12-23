<?php
$welcome = page_section('home', 'welcome');
$why = page_section('home', 'why');
?>
<section class="hero-shell" data-hero aria-label="Fertility education and support">
    <?php foreach ($heroes as $index => $hero): ?>
        <article class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" data-hero-slide aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"<?= $index === 0 ? '' : ' inert' ?>>
            <div class="wrap intro">
                <div class="intro-copy">
                    <p class="eyebrow">Fertility education &amp; advocacy</p>
                    <h1><?= preg_replace('/\b(safe space|parenthood|focused solutions|every step)\b/i', '<em>$1</em>', e($hero['headline']), 1) ?></h1>
                    <p class="summary"><?= e($hero['subheading']) ?></p>
                    <div class="intro-links">
                        <?php if ($hero['cta_label']): ?><a class="button button-primary" href="<?= e(url($hero['cta_link'])) ?>"><?= e($hero['cta_label']) ?> <?= site_icon('arrow') ?></a><?php endif; ?>
                        <?php if ($hero['secondary_label']): ?><a class="button button-secondary" href="<?= e(url($hero['secondary_link'])) ?>"><?= e($hero['secondary_label']) ?></a><?php endif; ?>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="<?= e(media_url($hero['image_path'])) ?>" <?= image_sources($hero['image_path']) ?> alt="<?= e($hero['image_alt']) ?>" fetchpriority="<?= $index === 0 ? 'high' : 'low' ?>" draggable="false">
                    <svg viewBox="0 0 104 94" fill="none" aria-hidden="true">
                        <path d="M5 74Q40 69 60 88M16 34Q54 44 72 72M52 6Q76 29 86 58" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (count($heroes) > 1): ?>
        <div class="wrap slide-nav">
            <div class="hero-controls" role="group" aria-label="Hero slides">
                <button type="button" data-hero-prev aria-label="Previous slide"><?= site_icon('back') ?></button>
                <span aria-live="polite" data-hero-status>1 / <?= count($heroes) ?></span>
                <button type="button" data-hero-next aria-label="Next slide"><?= site_icon('arrow') ?></button>
            </div>
        </div>
    <?php elseif (!$heroes): ?>
        <div class="wrap section">
            <p class="eyebrow">EMB Chronicles</p>
            <h1 class="page-title mt-5">Fertility guidance for every step</h1>
            <a class="button button-primary mt-8" href="<?= e(url('/appointment')) ?>">Book a session <?= site_icon('arrow') ?></a>
        </div>
    <?php endif; ?>
</section>

<nav class="pathways" aria-label="Find support">
    <div class="wrap">
        <?php foreach ([
            ['chat','Consultations','Talk to an educator','/services'],
            ['clinic','Find a clinic','Explore the directory','/clinics'],
            ['people','Community','Join a support group','/community'],
            ['heart','FIYFF Foundation','Explore fertility grants','/fiyff-foundation'],
        ] as [$icon,$label,$detail,$path]): ?>
            <a href="<?= e(url($path)) ?>">
                <span><?= site_icon($icon) ?></span>
                <div><strong><?= e($label) ?></strong><small><?= e($detail) ?></small></div>
                <?= site_icon('arrow') ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>

<?php if ($featuredClinics): ?>
    <section class="wrap section">
        <p class="eyebrow"><?= e(date('F Y')) ?> spotlight</p>
        <div class="section-top">
            <h2 class="section-heading">Featured clinics &amp; hospitals</h2>
            <a class="text-link" href="<?= e(url('/clinics')) ?>">See all facilities <?= site_icon('arrow') ?></a>
        </div>
        <?php $clinics = $featuredClinics; require BASE_PATH . '/views/partials/clinic-cards.php'; ?>
    </section>
<?php endif; ?>

<?php if ($welcome): ?>
    <section class="wrap section introduction <?= $welcome['image_path'] ? 'with-photo' : '' ?>">
        <?php if ($welcome['image_path']): ?>
            <img class="profile-photo" src="<?= e(media_url($welcome['image_path'])) ?>" <?= image_sources($welcome['image_path']) ?> alt="<?= e($welcome['image_alt']) ?>" loading="lazy">
        <?php endif; ?>
        <div>
            <p class="eyebrow"><?= e($welcome['eyebrow'] ?: 'About us') ?></p>
            <h2 class="section-heading mt-4"><?= e($welcome['heading']) ?></h2>
            <div class="prose-warm mt-5"><?= safe_html($welcome['content']) ?></div>
            <div class="mt-6 flex flex-wrap gap-6">
                <?php if ((int) setting('stats_members') > 0): ?><p><strong class="stat"><?= number_format((int) setting('stats_members')) ?>+</strong> STEM community members</p><?php endif; ?>
                <?php if ((int) setting('stats_families') > 0): ?><p><strong class="stat"><?= number_format((int) setting('stats_families')) ?></strong> families supported</p><?php endif; ?>
            </div>
            <a class="text-link mt-7" href="<?= e(url($welcome['link_url'] ?: '/about')) ?>"><?= e($welcome['link_label'] ?: 'About us') ?> <?= site_icon('arrow') ?></a>
        </div>
    </section>
<?php endif; ?>

<?php if ($services): ?>
<section class="section border-y border-line">
    <div class="wrap">
        <p class="eyebrow">Our services</p>
        <div class="section-top">
            <h2 class="section-heading">How we can help</h2>
            <a class="text-link" href="<?= e(url('/services')) ?>">All services <?= site_icon('arrow') ?></a>
        </div>
        <?php require BASE_PATH . '/views/partials/service-cards.php'; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($events): ?>
<section class="wrap section">
    <p class="eyebrow">Get involved</p>
    <div class="section-top">
        <h2 class="section-heading">Featured events</h2>
        <a class="text-link" href="<?= e(url('/events')) ?>">All events <?= site_icon('arrow') ?></a>
    </div>
    <?php foreach ($events as $event): ?>
        <a class="event-row" href="<?= e(url('/events/' . $event['slug'])) ?>">
            <div class="date-block"><?= e(format_date($event['event_date'], 'd M Y')) ?></div>
            <div>
                <span class="text-sm text-muted"><?= e($event['event_type']) ?></span>
                <h3 class="font-display text-3xl text-wine"><?= e($event['title']) ?></h3>
            </div>
            <?= site_icon('arrow') ?>
        </a>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php if ($testimonials): ?>
<section class="section bg-blush" data-testimonials>
    <div class="mx-auto max-w-content px-5 lg:px-6">
        <div class="grid gap-12 lg:grid-cols-[.7fr_1.3fr]">
            <div>
                <p class="eyebrow">Testimonials</p>
                <h2 class="section-heading mt-4">Kind words from people we have supported</h2>
                <div class="mt-8 flex gap-2">
                    <button class="carousel-button" data-testimonial-prev aria-label="Previous testimonial">←</button>
                    <button class="carousel-button" data-testimonial-next aria-label="Next testimonial">→</button>
                </div>
                <a class="text-link mt-7 inline-flex" href="<?= e(url('/testimonials')) ?>">Read or share a testimonial →</a>
            </div>
            <div class="testimonial-stage">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <figure class="testimonial <?= $index === 0 ? 'is-active' : '' ?>" data-testimonial aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"<?= $index === 0 ? '' : ' inert' ?>>
                        <blockquote>“<?= e($testimonial['quote']) ?>”</blockquote>
                        <figcaption class="mt-7 flex items-center gap-4">
                            <?php if ($testimonial['photo_path']): ?><img src="<?= e(media_url($testimonial['photo_path'])) ?>" alt="<?= e($testimonial['photo_alt']) ?>" loading="lazy"><?php endif; ?>
                            <span class="font-bold text-wine"><?= e($testimonial['client_name']) ?></span>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($why): ?>
<section class="section">
    <div class="wrap max-w-4xl text-center">
        <p class="eyebrow"><?= e($why['eyebrow']) ?></p>
        <h2 class="section-heading mt-4"><?= e($why['heading']) ?></h2>
        <div class="prose-warm mt-4"><?= safe_html($why['content']) ?></div>
        <a class="button button-primary mt-8" href="<?= e(url($why['link_url'] ?: '/contact')) ?>"><?= e($why['link_label'] ?: 'Contact us') ?> <?= site_icon('arrow') ?></a>
    </div>
</section>
<?php endif; ?>
