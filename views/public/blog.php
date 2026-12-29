<?php $lead = array_shift($posts); ?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title">The EMB Chronicles blog</h1>
        <p class="lead">Clear fertility education, treatment insights and community perspectives for the journey ahead.</p>
    </div>
</section>
<?php if ($lead): ?>
    <article class="wrap band-end">
        <?php if ($lead['cover_image']): ?><a class="frame wide arc-tl" href="<?= e(url('/blog/' . $lead['slug'])) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(media_url($lead['cover_image'])) ?>" <?= image_sources($lead['cover_image'], '95vw') ?> alt=""></a><?php endif; ?>
        <p class="kicker mt-7"><?= e(format_date($lead['published_at'], 'j F Y')) ?></p>
        <h2 class="section-heading"><?= e($lead['title']) ?></h2>
        <p class="lead"><?= e($lead['excerpt']) ?></p>
        <a class="plain-link mt-6" href="<?= e(url('/blog/' . $lead['slug'])) ?>">Read article</a>
        <?php
        if ($posts) {
            $rows = array_map(static fn (array $post): array => [
                'href' => url('/blog/' . $post['slug']), 'title' => $post['title'], 'text' => $post['excerpt'],
                'meta' => format_date($post['published_at'], 'j F Y'),
                'image' => $post['cover_image'], 'alt' => $post['cover_alt'], 'action' => 'Read article',
            ], $posts);
            require BASE_PATH . '/views/partials/media-rows.php';
        }
        ?>
    </article>
<?php else: ?>
    <section class="wrap band ruled">
        <h2 class="section-heading">Articles are coming soon</h2>
        <p class="lead">Please check back for new fertility education and community stories.</p>
        <a class="plain-link mt-6" href="<?= e(url('/events')) ?>">View events</a>
    </section>
<?php endif; ?>
