<?php
$now = date('Y-m-d H:i:s');
$groups = ['upcoming' => [], 'grants' => [], 'past' => []];
foreach ($events as $event) {
    $isPast = $event['event_date'] && $event['event_date'] < $now;
    $groups[$event['event_type'] === 'Grant Program' ? 'grants' : ($isPast ? 'past' : 'upcoming')][] = $event;
}
$next = array_shift($groups['upcoming']);
$toRows = static fn (array $items, string $action): array => array_map(static fn (array $event): array => [
    'href' => url('/events/' . $event['slug']),
    'title' => $event['title'],
    'text' => $event['excerpt'],
    'meta' => $event['event_type'] === 'Grant Program' ? '' : format_date($event['event_date'], 'j F Y'),
    'image' => $event['cover_image'],
    'alt' => $event['cover_alt'],
    'action' => $action,
], $items);
?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title wide">Events, conversations and opportunities</h1>
        <p class="lead">Live education, community conversations, practical STEM sessions and FIYFF grant programs.</p>
        <form method="get" action="<?= e(url('/events')) ?>" class="filter-row">
            <?php if ($activeType): ?><input type="hidden" name="type" value="<?= e($activeType) ?>"><?php endif; ?>
            <label class="sr-only" for="event-search">Search events</label>
            <input id="event-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Search events" class="form-control">
            <button class="button button-outline">Search</button>
            <div>
                <a class="filter-chip <?= $activeType === '' ? 'is-active' : '' ?>" href="<?= e(url('/events?' . http_build_query(['q' => $search]))) ?>">All</a>
                <?php foreach ($types as $type): ?><a class="filter-chip <?= $activeType === $type['event_type'] ? 'is-active' : '' ?>" href="<?= e(url('/events?' . http_build_query(['type' => $type['event_type'], 'q' => $search]))) ?>"><?= e($type['event_type']) ?></a><?php endforeach; ?>
            </div>
        </form>
    </div>
</section>

<?php if ($next): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Coming up</h2>
    <article class="split <?= $next['cover_image'] ? '' : 'no-photo' ?>">
        <?php if ($next['cover_image']): ?><div class="frame arc-tl"><img src="<?= e(media_url($next['cover_image'])) ?>" <?= image_sources($next['cover_image']) ?> alt="<?= e($next['cover_alt']) ?>"></div><?php endif; ?>
        <div>
            <p class="kicker"><?= e(format_date($next['event_date'], 'j F Y, g:i A')) ?> · <?= e($next['location']) ?></p>
            <h3 class="split-title"><?= e($next['title']) ?></h3>
            <p class="mt-4 text-muted"><?= e($next['excerpt']) ?></p>
            <div class="intro-links"><a class="button button-primary" href="<?= e(url('/events/' . $next['slug'])) ?>">View details</a></div>
        </div>
    </article>
    <?php if ($groups['upcoming']): $rows = $toRows($groups['upcoming'], 'View details'); require BASE_PATH . '/views/partials/media-rows.php'; endif; ?>
</section>
<?php endif; ?>

<?php foreach ([['grants', 'Grant programs', 'View grant'], ['past', 'Past events', 'Read the report']] as [$group, $heading, $action]): ?>
    <?php if ($groups[$group]): ?>
        <section class="wrap band ruled">
            <h2 class="section-heading"><?= e($heading) ?></h2>
            <?php $rows = $toRows($group === 'past' ? array_reverse($groups[$group]) : $groups[$group], $action); require BASE_PATH . '/views/partials/media-rows.php'; ?>
        </section>
    <?php endif; ?>
<?php endforeach; ?>

<?php if (!$events): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">No matching events</h2>
    <p class="lead">Try a different search or clear the active filter.</p>
    <div class="intro-links"><a class="button button-outline" href="<?= e(url('/events')) ?>">Clear filters</a></div>
</section>
<?php endif; ?>

<section class="wrap band-end">
    <div class="quiet-panel panel-row">
        <div>
            <h2 class="split-title">Hear about the next one</h2>
            <p class="mt-2">Join the mailing list for dates and registration.</p>
        </div>
        <form action="<?= e(url('/newsletter')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
            <label class="sr-only" for="events-email">Email address</label>
            <input id="events-email" class="form-control" type="email" name="email" placeholder="Email address" autocomplete="email" required>
            <button class="button button-primary">Subscribe</button>
        </form>
    </div>
</section>
