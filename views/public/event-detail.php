<?php
$isGrant = $event['event_type'] === 'Grant Program';
$isPast = !$isGrant && $event['event_date'] && $event['event_date'] < date('Y-m-d H:i:s');
$ctaLink = editorial_link($event['external_link'] ?: ($isGrant ? '/grant-application/' . $event['slug'] : '/contact'));
$place = $event['location_mode'] === 'online' && stripos((string) $event['location'], 'online') === false
    ? 'Online, ' . $event['location']
    : (string) $event['location'];
?>
<section class="page-head">
    <div class="wrap">
        <a class="back-link" href="<?= e(url('/events')) ?>"><?= site_icon('back') ?> All events</a>
        <h1 class="page-title wide"><?= e($event['title']) ?></h1>
        <p class="lead"><strong><?= e($isGrant ? $event['event_type'] : format_date($event['event_date'], $isPast ? 'j F Y' : 'j F Y, g:i A')) ?></strong> · <?= e(rtrim($place, '. ')) ?></p>
        <p class="lead"><?= e($event['excerpt']) ?></p>
        <?php if (!$isPast): ?>
            <div class="intro-links"><a class="button button-primary" href="<?= e($ctaLink) ?>"<?= $event['external_link'] && str_starts_with((string) $event['external_link'], 'http') ? ' target="_blank" rel="noopener"' : '' ?>><?= $isGrant ? 'Apply for this grant' : 'Join or register' ?></a></div>
        <?php endif; ?>
    </div>
</section>
<?php if ($event['cover_image']): ?>
    <div class="wrap"><div class="frame wide arc-tr"><img src="<?= e(media_url($event['cover_image'])) ?>" <?= image_sources($event['cover_image'], '95vw') ?> alt="<?= e($event['cover_alt']) ?>"></div></div>
<?php endif; ?>

<article class="wrap band">
    <div class="prose-warm prose-large reading"><?= safe_html($event['description']) ?></div>

    <?php if ($gallery): ?>
        <section class="mt-14" aria-labelledby="event-gallery-title">
            <h2 id="event-gallery-title" class="section-heading">Moments from this event</h2>
            <div class="photo-grid" data-event-gallery>
                <?php foreach ($gallery as $image): ?>
                    <a class="frame" href="<?= e(media_url(MediaUploader::preferOriginal($image['image_path']))) ?>" data-gallery-photo>
                        <img src="<?= e(media_url($image['image_path'])) ?>" <?= image_sources($image['image_path']) ?> alt="<?= e($image['alt_text']) ?>" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
            <dialog class="photo-viewer" aria-label="Event photos" data-photo-viewer>
                <img alt="">
                <div>
                    <button type="button" aria-label="Previous photo" data-photo-prev>←</button>
                    <span aria-live="polite"></span>
                    <button type="button" aria-label="Next photo" data-photo-next>→</button>
                    <button type="button" aria-label="Close gallery" data-photo-close>×</button>
                </div>
            </dialog>
        </section>
    <?php endif; ?>

    <?php if ($isGrant): ?>
        <section class="mt-14">
            <h2 class="section-heading">A transparent application journey</h2>
            <ol class="divided">
                <?php foreach (['Check eligibility', 'Submit one complete form', 'Wait for a private review'] as $index => $step): ?>
                    <li><h3><span><?= $index + 1 ?></span> <?= e($step) ?></h3></li>
                <?php endforeach; ?>
            </ol>
            <p class="small-print">Eligibility does not guarantee selection. Applications are reviewed with care and privacy.</p>
        </section>
    <?php endif; ?>

    <?php if ($isPast): ?>
        <div class="intro-links"><a class="button button-primary" href="<?= e(url('/community')) ?>">Join the community</a><a class="plain-link" href="<?= e(url('/events')) ?>">All events</a></div>
    <?php endif; ?>
</article>

<?php if ($related): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">More events and opportunities</h2>
    <?php
    $rows = array_map(static fn (array $item): array => [
        'href' => url('/events/' . $item['slug']), 'title' => $item['title'], 'text' => $item['excerpt'],
        'meta' => $item['event_type'] === 'Grant Program' ? $item['event_type'] : format_date($item['event_date'], 'j F Y'),
        'image' => $item['cover_image'], 'alt' => $item['cover_alt'], 'action' => 'View details',
    ], $related);
    require BASE_PATH . '/views/partials/media-rows.php';
    ?>
</section>
<?php endif; ?>
