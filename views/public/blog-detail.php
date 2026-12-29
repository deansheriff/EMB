<section class="page-head">
    <div class="wrap">
        <a class="back-link" href="<?= e(url('/blog')) ?>"><?= site_icon('back') ?> Back to the blog</a>
        <h1 class="page-title wide"><?= e($post['title']) ?></h1>
        <p class="lead"><?= e($post['excerpt']) ?></p>
        <p class="mt-4 text-muted">By <?= e($post['author_name'] ?: 'EMB Chronicles') ?>, <?= e(format_date($post['published_at'], 'j F Y')) ?></p>
    </div>
</section>
<?php if ($post['cover_image']): ?>
    <div class="wrap"><div class="frame wide arc-tr"><img src="<?= e(media_url($post['cover_image'])) ?>" <?= image_sources($post['cover_image'], '95vw') ?> alt="<?= e($post['cover_alt']) ?>"></div></div>
<?php endif; ?>
<article class="wrap band">
    <div class="reading centred">
        <div class="prose-warm prose-large"><?= safe_html($post['content']) ?></div>
        <div class="closing-strip mt-12">
            <p>Article text is education, not medical advice.</p>
            <a class="button button-primary" href="<?= e(url('/appointment')) ?>">Book a session</a>
        </div>
    </div>
</article>
<?php if ($related): ?>
<section class="wrap band ruled">
    <h2 class="section-heading">Related articles</h2>
    <?php
    $rows = array_map(static fn (array $item): array => [
        'href' => url('/blog/' . $item['slug']), 'title' => $item['title'], 'text' => $item['excerpt'],
        'meta' => format_date($item['published_at'], 'j F Y'),
        'image' => $item['cover_image'], 'alt' => $item['cover_alt'], 'action' => 'Read article',
    ], $related);
    require BASE_PATH . '/views/partials/media-rows.php';
    ?>
</section>
<?php endif; ?>
