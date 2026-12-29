<?php
$welcome = page_section('home', 'welcome');
$why = page_section('home', 'why');
$foundation = page_section('fiyff', 'mission');
$foundationImage = $foundation['image_path'] ?? '';
$storeUrl = trim((string) setting('selar_url'));
// A row mixing photos and blanks looks broken, so show event photos only when every event has one.
$eventPhotos = $events && !array_filter($events, static fn (array $event): bool => trim((string) $event['cover_image']) === '');
?>
<section class="hero-shell" data-hero aria-label="Fertility education and support">
    <?php foreach ($heroes as $index => $hero): ?>
        <article class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" data-hero-slide aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"<?= $index === 0 ? '' : ' inert' ?>>
            <div class="wrap hero-split">
                <div>
                    <?php $headingTag = $index === 0 ? 'h1' : 'h2'; ?>
                    <<?= $headingTag ?> class="hero-title"><?= e($hero['headline']) ?></<?= $headingTag ?>>
                    <p class="hero-summary"><?= e($hero['subheading']) ?></p>
                    <div class="intro-links">
                        <?php if ($hero['cta_label']): ?><a class="button button-primary" href="<?= e(editorial_link($hero['cta_link'])) ?>"><?= e($hero['cta_label']) ?></a><?php endif; ?>
                        <?php if ($hero['secondary_label']): ?><a class="plain-link" href="<?= e(editorial_link($hero['secondary_link'])) ?>"><?= e($hero['secondary_label']) ?></a><?php endif; ?>
                    </div>
                </div>
                <div class="frame arc-bl">
                    <img src="<?= e(media_url($hero['image_path'])) ?>" <?= image_sources($hero['image_path'], '(max-width: 900px) 95vw, 700px') ?> alt="<?= e($hero['image_alt']) ?>" fetchpriority="<?= $index === 0 ? 'high' : 'low' ?>" draggable="false">
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$heroes): ?>
        <div class="wrap hero-split">
            <div>
                <h1 class="hero-title">Fertility education and support</h1>
                <div class="intro-links"><a class="button button-primary" href="<?= e(url('/appointment')) ?>">Book a session</a></div>
            </div>
        </div>
    <?php endif; ?>
    <?php if (count($heroes) > 1): ?>
        <div class="wrap hero-controls" role="group" aria-label="Hero slides">
            <button type="button" class="step-button" data-hero-prev aria-label="Previous slide"><?= site_icon('back') ?></button>
            <button type="button" class="step-button" data-hero-next aria-label="Next slide"><?= site_icon('arrow') ?></button>
            <span aria-live="polite" data-hero-status>1 / <?= count($heroes) ?></span>
        </div>
    <?php endif; ?>
</section>

<nav class="wrap pathways" aria-label="Find support">
    <?php foreach ([
        ['Consultations', 'Talk through results, options and next steps', '/services'],
        ['Clinic directory', 'Services, addresses and helplines', '/clinics'],
        ['Community', 'For people trying to conceive and STEM graduates', '/community'],
        ['Fertility grants', 'Support through the FIYFF Foundation', '/fiyff-foundation'],
    ] as [$label, $summary, $path]): ?>
        <a href="<?= e(url($path)) ?>">
            <strong><?= e($label) ?> <?= site_icon('arrow') ?></strong>
            <span><?= e($summary) ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($featuredClinics): ?>
    <section class="wrap band" id="featured-clinic">
        <h2 class="section-heading">Featured <?= count($featuredClinics) > 1 ? 'clinics' : 'clinic' ?> this month</h2>
        <?php foreach ($featuredClinics as $facility): ?>
            <?php $helpline = trim((string) ($facility['helpline'] ?: $facility['phone'])); ?>
            <article class="split <?= $facility['image_path'] ? '' : 'no-photo' ?>">
                <?php if ($facility['image_path']): ?>
                    <div class="frame arc-tr"><img src="<?= e(media_url($facility['image_path'])) ?>" <?= image_sources($facility['image_path']) ?> alt="<?= e($facility['image_alt']) ?>" loading="lazy"></div>
                <?php endif; ?>
                <div>
                    <h3 class="split-title"><?= e($facility['name']) ?></h3>
                    <p class="mt-1 font-medium text-muted"><?= e($facility['city']) ?></p>
                    <p class="mt-4 text-muted"><?= e(excerpt($facility['description'], 220)) ?></p>
                    <div class="intro-links">
                        <a class="button button-primary" href="<?= e(url('/clinics/' . $facility['slug'])) ?>">View clinic profile</a>
                        <?php if ($helpline !== ''): ?><a class="button button-outline" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $helpline)) ?>">Call helpline</a><?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        <a class="plain-link mt-8" href="<?= e(url('/clinics')) ?>">See all clinics</a>
    </section>
<?php endif; ?>

<?php if ($welcome): ?>
    <section class="wrap band ruled">
        <div class="split even <?= $welcome['image_path'] ? '' : 'no-photo' ?>">
            <div>
                <h2 class="section-heading"><?= e($welcome['heading']) ?></h2>
                <div class="prose-warm mt-5"><?= safe_html($welcome['content']) ?></div>
                <?php if ((int) setting('stats_members') > 0 || (int) setting('stats_families') > 0): ?>
                    <div class="mt-6 flex flex-wrap gap-8">
                        <?php if ((int) setting('stats_members') > 0): ?><p><strong class="stat"><?= number_format((int) setting('stats_members')) ?>+</strong> STEM community members</p><?php endif; ?>
                        <?php if ((int) setting('stats_families') > 0): ?><p><strong class="stat"><?= number_format((int) setting('stats_families')) ?></strong> families supported</p><?php endif; ?>
                    </div>
                <?php endif; ?>
                <a class="plain-link mt-7" href="<?= e(editorial_link($welcome['link_url'] ?: '/about')) ?>"><?= e($welcome['link_label'] ?: 'More about us') ?></a>
            </div>
            <?php if ($welcome['image_path']): ?>
                <div class="frame arc-bl"><img src="<?= e(media_url($welcome['image_path'])) ?>" <?= image_sources($welcome['image_path']) ?> alt="<?= e($welcome['image_alt']) ?>" loading="lazy"></div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($services): ?>
    <section class="wrap band ruled">
        <h2 class="section-heading">Support for the questions in front of you</h2>
        <div class="service-rows">
            <?php foreach ($services as $service): ?>
                <a href="<?= e(url('/services/' . $service['slug'])) ?>">
                    <strong><?= e($service['title']) ?></strong>
                    <span><?= e(excerpt((string) $service['excerpt'], 130)) ?></span>
                    <?= site_icon('arrow') ?>
                </a>
            <?php endforeach; ?>
        </div>
        <a class="plain-link mt-8" href="<?= e(url('/services')) ?>">All services</a>
    </section>
<?php endif; ?>

<section class="wrap home-foundation">
    <div class="foundation-panel">
        <div>
            <h2 class="section-heading">The FIYFF Foundation helps couples reach care</h2>
            <p class="mt-5">The Fatima Ibrahim Yakubu Fertility Foundation is our NGO arm: awareness, advocacy and practical financial support for eligible couples.</p>
            <div class="intro-links"><a class="button button-dark" href="<?= e(url('/fiyff-foundation')) ?>">About the foundation and grants</a></div>
        </div>
        <?php if ($foundationImage !== ''): ?>
            <div class="frame"><img src="<?= e(media_url($foundationImage)) ?>" <?= image_sources($foundationImage) ?> alt="<?= e($foundation['image_alt']) ?>" loading="lazy"></div>
        <?php endif; ?>
    </div>
</section>

<?php if ($events): ?>
    <section class="wrap band">
        <h2 class="section-heading">Out in the community</h2>
        <div class="event-row <?= $eventPhotos ? 'with-photos' : '' ?>">
            <?php foreach ($events as $event): ?>
                <a href="<?= e(url('/events/' . $event['slug'])) ?>">
                    <?php if ($eventPhotos): ?><div class="frame arc-tl"><img src="<?= e(media_url($event['cover_image'])) ?>" <?= image_sources($event['cover_image']) ?> alt="<?= e($event['cover_alt']) ?>" loading="lazy"></div><?php endif; ?>
                    <time datetime="<?= e(format_date($event['event_date'], 'Y-m-d')) ?>"><?= e(format_date($event['event_date'], 'j F Y')) ?></time>
                    <h3><?= e($event['title']) ?></h3>
                    <p><?= e($event['excerpt']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
        <a class="plain-link mt-8" href="<?= e(url('/events')) ?>">All events</a>
    </section>
<?php endif; ?>

<?php if ($testimonials): ?>
    <section class="wrap band ruled" data-testimonials aria-label="Testimonials">
        <div class="testimonial-stage">
            <?php foreach ($testimonials as $index => $testimonial): ?>
                <figure class="testimonial <?= $index === 0 ? 'is-active' : '' ?>" data-testimonial aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"<?= $index === 0 ? '' : ' inert' ?>>
                    <blockquote><?= e($testimonial['quote']) ?></blockquote>
                    <figcaption><?= e($testimonial['client_name']) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="testimonial-controls">
            <?php if (count($testimonials) > 1): ?>
                <button type="button" class="step-button" data-testimonial-prev aria-label="Previous story"><?= site_icon('back') ?></button>
                <button type="button" class="step-button" data-testimonial-next aria-label="Next story"><?= site_icon('arrow') ?></button>
                <span aria-live="polite" data-testimonial-status>1 / <?= count($testimonials) ?></span>
            <?php endif; ?>
            <a class="plain-link" href="<?= e(url('/testimonials')) ?>">Read or share a story</a>
        </div>
    </section>
<?php endif; ?>

<?php if (valid_selar_link($storeUrl)): ?>
    <section class="wrap closing-strip">
        <div>
            <h2 class="section-heading">Guides and resources</h2>
            <p>Buy our guides and class recordings through our secure Selar store.</p>
        </div>
        <a class="button button-primary" href="<?= e($storeUrl) ?>" target="_blank" rel="noopener noreferrer">Visit the shop</a>
    </section>
<?php endif; ?>

<?php if ($why): ?>
    <section class="wrap closing-strip">
        <div>
            <h2 class="section-heading"><?= e($why['heading']) ?></h2>
            <div class="prose-warm"><?= safe_html($why['content']) ?></div>
        </div>
        <a class="button button-outline" href="<?= e(editorial_link($why['link_url'] ?: '/contact')) ?>"><?= e($why['link_label'] ?: 'Contact us') ?></a>
    </section>
<?php endif; ?>
