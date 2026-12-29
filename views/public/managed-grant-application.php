<?php
$sectionCount = count($sections);
$totalSteps = $sectionCount + 1;
$storageKey = (int) $form['allow_save_progress'] ? 'embGrantDraft:' . $form['slug'] : '';
?>
<section class="grant-app-shell" data-grant-application data-storage-key="<?= e($storageKey) ?>">
    <?php if (isset($_GET['sent'])): ?>
        <div class="wrap page-head">
            <h1 class="page-title">Thank you for applying</h1>
            <p class="lead"><?= e($form['success_message'] ?: 'Your application has been received and will be reviewed with care.') ?></p>
            <dl class="facts reading"><div><dt>Your application reference</dt><dd><?= e($_SESSION['grant_code'] ?? '') ?></dd></div></dl>
            <p class="small-print">Keep this reference for any follow-up with the FIYFF team.</p>
            <div class="intro-links"><a class="button button-outline" href="<?= e(url('/fiyff-foundation')) ?>">Return to the FIYFF Foundation</a></div>
        </div>
    <?php elseif (!$availability['accepting']): ?>
        <div class="wrap page-head">
            <h1 class="page-title"><?= e($form['title']) ?></h1>
            <p class="lead"><?= e($availability['message']) ?></p>
            <div class="intro-links"><a class="button button-outline" href="<?= e(url('/fiyff-foundation')) ?>">View the FIYFF Foundation</a><a class="plain-link" href="<?= e(url('/events')) ?>">Explore events</a></div>
        </div>
    <?php else: ?>
        <section class="grant-welcome" data-grant-welcome>
            <div class="wrap page-head with-aside">
                <div>
                    <h1 class="page-title"><?= e($form['title']) ?></h1>
                    <p class="lead"><?= e($form['intro']) ?></p>
                    <?php if ($form['eligibility_notice']): ?><p class="lead"><?= e($form['eligibility_notice']) ?></p><?php endif; ?>
                    <div class="intro-links">
                        <button class="button button-primary" type="button" data-grant-start>Start application</button>
                        <?php if ((int) $form['allow_save_progress'] === 1): ?><span class="text-muted">Your typed answers can be saved on this device.</span><?php endif; ?>
                    </div>
                </div>
                <aside>
                    <h2 class="split-title"><?= $totalSteps ?> straightforward steps</h2>
                    <ol class="facts mt-5">
                        <?php foreach ($sections as $index => $section): ?>
                            <li><strong><?= $index + 1 ?>. <?= e($section['title']) ?></strong><span><?= count($section['fields']) ?> <?= count($section['fields']) === 1 ? 'question' : 'questions' ?></span></li>
                        <?php endforeach; ?>
                        <li><strong><?= $totalSteps ?>. Review and consent</strong><span>Check and submit</span></li>
                    </ol>
                    <p class="small-print">Private and confidential. Uploaded documents are available only to authorised grant reviewers.</p>
                </aside>
            </div>
        </section>

        <section class="grant-form-view" data-grant-form-view hidden>
            <aside class="grant-step-sidebar">
                <strong class="split-title">Grant application</strong>
                <p class="mt-2 text-muted" data-grant-step-count>Step 1 of <?= $totalSteps ?></p>
                <nav class="mt-8 space-y-2" aria-label="Application progress">
                    <?php foreach ($sections as $index => $section): ?>
                        <button type="button" class="grant-step-link <?= $index === 0 ? 'is-active' : '' ?>" data-grant-nav="<?= $index + 1 ?>" <?= $index > 0 ? 'disabled' : '' ?>><span><?= $index + 1 ?></span><?= e($section['title']) ?></button>
                    <?php endforeach; ?>
                    <button type="button" class="grant-step-link" data-grant-nav="<?= $totalSteps ?>" disabled><span><?= $totalSteps ?></span>Review &amp; consent</button>
                </nav>
                <?php if ((int) $form['allow_save_progress'] === 1): ?><button class="button button-outline mt-8 w-full" type="button" data-grant-save>Save &amp; exit</button><?php endif; ?>
            </aside>

            <div class="grant-form-main">
                <header class="grant-mobile-progress">
                    <div><strong class="font-display text-xl text-wine">Grant application</strong><p class="text-xs text-muted" data-grant-step-count>Step 1 of <?= $totalSteps ?></p></div>
                    <?php if ((int) $form['allow_save_progress'] === 1): ?><button class="text-xs font-bold text-berry" type="button" data-grant-save>Save &amp; exit</button><?php endif; ?>
                </header>
                <form method="post" action="<?= e(url('/grants/' . $form['slug'] . '/apply')) ?>" enctype="multipart/form-data" data-grant-form novalidate>
                    <?= csrf_field() ?>
                    <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <?php foreach ($sections as $sectionIndex => $section): ?>
                        <section class="grant-step-panel <?= $sectionIndex === 0 ? 'is-active' : '' ?>" data-grant-step="<?= $sectionIndex + 1 ?>">
                            <p class="kicker">Step <?= $sectionIndex + 1 ?> of <?= $totalSteps ?></p>
                            <h2 class="section-heading"><?= e($section['title']) ?></h2>
                            <div class="mt-8 grid gap-5 border-t border-line pt-6 lg:grid-cols-6">
                                <?php foreach ($section['fields'] as $field):
                                    $options = json_decode((string) ($field['options_json'] ?? ''), true) ?: [];
                                    $validation = json_decode((string) ($field['validation_json'] ?? ''), true) ?: [];
                                    $columnClass = match ($field['width']) { 'third' => 'lg:col-span-2', 'half' => 'lg:col-span-3', default => 'lg:col-span-6' };
                                    $required = (int) $field['is_required'] === 1;
                                    $oldValue = (string) old($field['field_key']);
                                    $fieldId = 'grant-' . $field['field_key'];
                                    $helpId = $field['help_text'] && $field['field_type'] !== 'checkbox' ? $fieldId . '-help' : '';
                                ?>
                                    <div class="form-field <?= $columnClass ?>" data-grant-field data-field-group data-label="<?= e($field['label']) ?>" data-type="<?= e($field['field_type']) ?>">
                                        <label for="grant-<?= e($field['field_key']) ?>"><?= e($field['label']) ?><?= $required ? ' <span>*</span>' : '' ?></label>
                                        <?php if ($field['field_type'] === 'textarea'): ?>
                                            <textarea<?= field_attrs($field['field_key'], $fieldId, $helpId) ?> class="form-control min-h-40" id="grant-<?= e($field['field_key']) ?>" name="<?= e($field['field_key']) ?>" placeholder="<?= e($field['placeholder']) ?>" <?= $required ? 'required' : '' ?> <?= isset($validation['minlength']) ? 'minlength="' . (int) $validation['minlength'] . '"' : '' ?> <?= isset($validation['maxlength']) ? 'maxlength="' . (int) $validation['maxlength'] . '"' : '' ?>><?= e($oldValue) ?></textarea>
                                        <?php elseif ($field['field_type'] === 'select'): ?>
                                            <select<?= field_attrs($field['field_key'], $fieldId, $helpId) ?> class="form-control" id="grant-<?= e($field['field_key']) ?>" name="<?= e($field['field_key']) ?>" <?= $required ? 'required' : '' ?>>
                                                <option value="">Choose one</option>
                                                <?php foreach ($options as $option): ?><option value="<?= e($option) ?>" <?= $oldValue === (string) $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?>
                                            </select>
                                        <?php elseif ($field['field_type'] === 'radio'): ?>
                                            <div class="grid gap-3 sm:grid-cols-2" id="grant-<?= e($field['field_key']) ?>">
                                                <?php foreach ($options as $option): ?><label class="choice-card"><input type="radio"<?= field_attrs($field['field_key'], $fieldId) ?> data-error-id="<?= e($fieldId) ?>-error" name="<?= e($field['field_key']) ?>" value="<?= e($option) ?>" <?= $oldValue === (string) $option ? 'checked' : '' ?> <?= $required ? 'required' : '' ?>><?= e($option) ?></label><?php endforeach; ?>
                                            </div>
                                        <?php elseif ($field['field_type'] === 'checkbox'): ?>
                                            <label class="consent-row"><input<?= field_attrs($field['field_key'], $fieldId, $helpId) ?> id="grant-<?= e($field['field_key']) ?>" type="checkbox" name="<?= e($field['field_key']) ?>" value="1" <?= $oldValue ? 'checked' : '' ?> <?= $required ? 'required' : '' ?>><span><?= e($field['help_text'] ?: $field['label']) ?></span></label>
                                        <?php elseif ($field['field_type'] === 'file'): ?>
                                            <input<?= field_attrs($field['field_key'], $fieldId, $helpId) ?> class="file-control" id="grant-<?= e($field['field_key']) ?>" type="file" name="<?= e($field['field_key']) ?>" accept=".jpg,.jpeg,.png,.pdf" <?= $required ? 'required' : '' ?>>
                                        <?php else: ?>
                                            <input<?= field_attrs($field['field_key'], $fieldId, $helpId) ?> class="form-control" id="grant-<?= e($field['field_key']) ?>" type="<?= e($field['field_type']) ?>" name="<?= e($field['field_key']) ?>" value="<?= e($oldValue) ?>" placeholder="<?= e($field['placeholder']) ?>" <?= $required ? 'required' : '' ?> <?= isset($validation['min']) ? 'min="' . e($validation['min']) . '"' : '' ?> <?= isset($validation['max']) ? 'max="' . e($validation['max']) . '"' : '' ?>>
                                        <?php endif; ?>
                                        <?php if ($field['help_text'] && $field['field_type'] !== 'checkbox'): ?><p class="field-help" id="<?= e($helpId) ?>"><?= e($field['help_text']) ?></p><?php endif; ?>
                                        <?= field_error($field['field_key'], $fieldId) ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-8 flex flex-col-reverse justify-between gap-3 sm:flex-row">
                                <?php if ($sectionIndex > 0): ?><button class="button button-outline" type="button" data-grant-back>Back</button><?php elseif ($storageKey): ?><button class="button button-outline" type="button" data-grant-save>Save for later</button><?php endif; ?>
                                <button class="button button-primary" type="button" data-grant-next>Continue</button>
                            </div>
                        </section>
                    <?php endforeach; ?>

                    <section class="grant-step-panel" data-grant-step="<?= $totalSteps ?>">
                        <p class="kicker">Step <?= $totalSteps ?> of <?= $totalSteps ?></p>
                        <h2 class="section-heading">Review and consent</h2>
                        <p class="mt-4 leading-7 text-muted">Review every section before submitting. Uploaded files are listed by filename and remain confidential.</p>
                        <div class="mt-8 space-y-5" data-grant-review></div>
                        <div class="mt-8 border-t border-line pt-7">
                            <h3 class="font-display text-2xl text-wine">Declarations</h3>
                            <div class="mt-5 space-y-5">
                                <label class="consent-row"><input type="checkbox" id="grant-accuracy" name="accuracy" value="1" required<?= field_attrs('accuracy', 'grant-accuracy') ?> data-missing="Confirm that your information is accurate."><span><strong class="block text-wine">Information accuracy</strong>I declare that this application is true, accurate, and complete to the best of my knowledge.</span></label><?= field_error('accuracy', 'grant-accuracy') ?>
                                <label class="consent-row"><input type="checkbox" id="grant-consent" name="consent" value="1" required<?= field_attrs('consent', 'grant-consent') ?> data-missing="Tick this box so the grant team can review your application."><span><strong class="block text-wine">Data-processing consent</strong>I consent to secure storage and processing of my personal and medical information solely for evaluating this grant application.</span></label><?= field_error('consent', 'grant-consent') ?>
                            </div>
                        </div>
                        <div class="mt-8 flex flex-col-reverse justify-between gap-3 sm:flex-row">
                            <button class="button button-outline" type="button" data-grant-back>Back</button>
                            <button class="button button-primary" type="submit" data-busy="Submitting…">Submit application</button>
                        </div>
                    </section>
                </form>
            </div>
        </section>
    <?php endif; ?>
</section>
