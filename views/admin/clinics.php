<?php
$id = (int) ($clinic['id'] ?? 0);
$live = $id && ($clinic['status'] ?? '') === 'published' && http_response_code() !== 422;
$profileUrl = $id ? url('/clinics/' . $clinic['slug']) : '';
?>
<header class="admin-page-header">
    <div><p class="text-sm text-muted">Directory and monthly features</p><h1>Clinics &amp; hospitals</h1></div>
    <a class="button button-primary" href="<?= e(url('/admin/clinics')) ?>">+ New profile</a>
</header>
<div class="admin-split">
    <section class="admin-card space-y-4">
        <a class="text-link" href="<?= e(url('/clinics')) ?>">View directory →</a>
        <?php if (!$clinics): ?><p class="text-muted">Save your first profile to see it here.</p><?php endif; ?>
        <?php foreach ($clinics as $item): ?>
            <a class="admin-list-card <?= $id === (int) $item['id'] ? 'is-active' : '' ?>" href="<?= e(url('/admin/clinics?edit=' . $item['id'])) ?>">
                <div class="min-w-0 flex-1 break-words">
                    <strong><?= e($item['name']) ?></strong>
                    <?php if ($item['feature_month']): ?><p class="field-help">Feature · <?= e(format_date($item['feature_month'], 'F Y')) ?></p><?php endif; ?>
                </div>
                <span class="status status-<?= e($item['status']) ?>"><?= e($item['status']) ?></span>
            </a>
        <?php endforeach; ?>
    </section>
    <form class="admin-card space-y-6" method="post" action="<?= e(url('/admin/clinics')) ?>" enctype="multipart/form-data" data-unsaved-form>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <h2><?= $id ? 'Edit profile' : 'New clinic or hospital' ?></h2>
        <?php if ($live): ?>
            <div class="form-field">
                <label for="campaign">Campaign link</label>
                <input id="campaign" class="form-control" readonly value="<?= e($profileUrl) ?>">
                <a class="text-link" href="<?= e($profileUrl) ?>" target="_blank" rel="noopener">Open public profile ↗</a>
            </div>
        <?php endif; ?>
        <p class="field-help">Only a name is needed for a draft. Complete all starred fields before publishing.</p>
        <div class="form-grid">
            <?php foreach ([
                'name'=>['Facility name *',190], 'slug'=>['URL slug (optional)',190],
                'description'=>['Overview *',3000,'textarea'], 'services'=>['Services * (one per line)',2000,'textarea'],
                'city'=>['City or region *',120], 'address'=>['Street address *',500],
                'phone'=>['Contact number *',40,'tel'], 'helpline'=>['Helpline',40,'tel'],
                'email'=>['Email',190,'email'], 'website_url'=>['Website (https)',500,'url'],
                'recommendations'=>['Recommendations and visitor information',3000,'textarea'],
            ] as $key => $field): ?>
                <div class="form-field <?= ($field[2] ?? '') === 'textarea' ? 'md:col-span-2' : '' ?>">
                    <label for="clinic-<?= $key ?>"><?= e($field[0]) ?></label>
                    <?php if (($field[2] ?? '') === 'textarea'): ?>
                        <textarea class="form-control" rows="4" id="clinic-<?= $key ?>" name="<?= $key ?>" maxlength="<?= $field[1] ?>"><?= e($clinic[$key] ?? '') ?></textarea>
                    <?php else: ?>
                        <input class="form-control" id="clinic-<?= $key ?>" type="<?= $field[2] ?? 'text' ?>" name="<?= $key ?>" maxlength="<?= $field[1] ?>" value="<?= e($clinic[$key] ?? '') ?>" <?= $key === 'name' ? 'required' : '' ?> <?= $id && $key === 'slug' ? 'readonly' : '' ?>>
                    <?php endif; ?>
                    <?php if ($key === 'slug'): ?><p class="field-help">Permanent after first save to keep campaign links working.</p><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <fieldset class="admin-fieldset space-y-4">
            <legend>Profile and link preview image</legend>
            <?php if (!empty($clinic['image_path'])): ?>
                <img class="max-h-64" src="<?= e(media_url($clinic['image_path'])) ?>" alt="<?= e($clinic['image_alt']) ?>">
                <label class="consent-row"><input type="checkbox" name="remove_image" value="1"> Remove image</label>
            <?php endif; ?>
            <label class="form-field">Photo (ideally 1500 × 1000)
                <input class="file-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
            </label>
            <label class="form-field">Alt text
                <input class="form-control" name="image_alt" maxlength="255" value="<?= e($clinic['image_alt'] ?? '') ?>">
            </label>
        </fieldset>
        <div class="form-grid">
            <label class="form-field">Visibility
                <select class="form-control" name="status">
                    <option value="draft">Draft</option>
                    <option value="published" <?= ($clinic['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </label>
            <label class="form-field">Feature month
                <input type="month" class="form-control" placeholder="YYYY-MM" name="feature_month" value="<?= e(substr((string) ($clinic['feature_month'] ?? ''), 0, 7)) ?>">
            </label>
        </div>
        <p class="field-help">Published profiles appear in the directory immediately. A feature month also highlights them on the homepage during that month. Clear the month for a standard listing.</p>
        <div class="admin-savebar">
            <button class="button button-primary" name="action" value="save">Save profile</button>
            <?php if ($id): ?><button class="button button-danger ml-auto" name="action" value="delete" formnovalidate data-confirm="Delete this profile? Existing campaign links will stop working.">Delete</button><?php endif; ?>
        </div>
    </form>
</div>
