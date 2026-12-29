<?php
/**
 * Divider rows with an optional landscape photo.
 * Expects $rows: href, title, text, meta, image, alt, action.
 * Photos show once at least half the rows have one; the gaps get a plain brand tile.
 */
$rowPhotos = count(array_filter(array_column($rows, 'image'))) * 2 >= count($rows);
?>
<div class="media-rows <?= $rowPhotos ? 'with-photos' : '' ?>">
    <?php foreach ($rows as $row): ?>
        <a href="<?= e($row['href']) ?>">
            <?php if ($rowPhotos): ?>
                <span class="frame"><?php if (!empty($row['image'])): ?><img src="<?= e(media_url($row['image'])) ?>" <?= image_sources($row['image'], '260px') ?> alt="<?= e($row['alt'] ?? '') ?>" loading="lazy"><?php endif; ?></span>
            <?php endif; ?>
            <span>
                <?php if (!empty($row['meta'])): ?><small><?= e($row['meta']) ?></small><?php endif; ?>
                <strong><?= e($row['title']) ?></strong>
                <span><?= e($row['text']) ?></span>
            </span>
            <em><?= e($row['action']) ?></em>
        </a>
    <?php endforeach; ?>
</div>
