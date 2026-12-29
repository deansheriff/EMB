<section class="page-head">
    <div class="wrap">
        <a class="back-link" href="<?= e(url('/events/' . $event['slug'])) ?>"><?= site_icon('back') ?> <?= e($event['title']) ?></a>
        <h1 class="page-title wide">Apply for <?= e($event['title']) ?></h1>
        <p class="lead">Complete each section carefully. Eligibility allows an application to be reviewed; it does not guarantee selection.</p>
    </div>
</section>

<section class="wrap band ruled <?= isset($_GET['sent']) ? '' : 'aside-first' ?>">
        <?php if (!isset($_GET['sent'])): ?>
        <nav class="step-list" aria-label="Application sections"><div><a href="#applicant">1. Applicant information</a><a href="#journey">2. Your journey</a><a href="#declarations">3. Declarations</a></div></nav>
        <?php endif; ?>
        <div>
            <?php if (isset($_GET['sent'])): ?>
                <div class="success-panel"><h2 class="section-heading">Application submitted</h2><p class="mt-3 text-muted">Keep your reference code: <strong><?= e($_SESSION['grant_code'] ?? '') ?></strong>. The FIYFF team will use your submitted contact details for any follow-up.</p></div>
            <?php else: ?>
            <form method="post" action="<?= e(url('/grant-application/' . $event['slug'])) ?>" class="ruled-steps" data-checked-form>
                <?= csrf_field() ?>
                <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
                <fieldset id="applicant"><legend class="form-section-title">Applicant information</legend><div class="mt-5 form-grid">
                    <div class="form-field"><label for="grant-name">Full name <span>*</span></label><input<?= field_attrs('full_name', 'grant-name') ?> data-missing="Enter your full name." class="form-control" id="grant-name" autocomplete="name" name="full_name" value="<?= e(old('full_name')) ?>" required><?= field_error('full_name', 'grant-name') ?></div>
                    <div class="form-field"><label for="grant-email">Email <span>*</span></label><input<?= field_attrs('email', 'grant-email') ?> data-missing="Enter an email address like name@example.com." class="form-control" type="email" id="grant-email" autocomplete="email" name="email" value="<?= e(old('email')) ?>" required><?= field_error('email', 'grant-email') ?></div>
                    <div class="form-field"><label for="grant-phone">Phone / WhatsApp <span>*</span></label><input<?= field_attrs('phone', 'grant-phone') ?> data-missing="Enter a phone or WhatsApp number." class="form-control" id="grant-phone" type="tel" autocomplete="tel" name="phone" value="<?= e(old('phone')) ?>" required><?= field_error('phone', 'grant-phone') ?></div>
                    <div class="form-field"><label for="grant-location">City / State <span>*</span></label><input<?= field_attrs('location', 'grant-location') ?> data-missing="Enter your city or state." class="form-control" id="grant-location" name="location" value="<?= e(old('location')) ?>" required><?= field_error('location', 'grant-location') ?></div>
                </div></fieldset>
                <fieldset id="journey"><legend class="form-section-title">Your journey</legend><div class="mt-5 space-y-5">
                    <div class="form-field"><label for="journey-summary">Please describe your fertility journey so far <span>*</span></label><textarea<?= field_attrs('journey_summary', 'journey-summary') ?> data-missing="Describe your journey in at least 30 characters." class="form-control min-h-40" id="journey-summary" name="journey_summary" required minlength="30"><?= e(old('journey_summary')) ?></textarea><?= field_error('journey_summary', 'journey-summary') ?></div>
                    <div class="form-field"><label for="support-need">How would this support help? <span>*</span></label><textarea<?= field_attrs('support_need', 'support-need') ?> data-missing="Tell us how this support would help." class="form-control min-h-40" id="support-need" name="support_need" required><?= e(old('support_need')) ?></textarea><?= field_error('support_need', 'support-need') ?></div>
                    <div class="form-field"><label for="clinic-status">Current clinic or consultation status</label><select class="form-control" id="clinic-status" name="clinic_status"><option value="">Choose one</option><?php foreach (['Not yet selected a clinic','Initial consultation completed','Tests in progress','Treatment plan received','Other'] as $item): ?><option <?= old('clinic_status') === $item ? 'selected' : '' ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
                </div></fieldset>
                <fieldset id="declarations"><legend class="form-section-title">Declarations</legend><div class="mt-5 space-y-4">
                    <label class="consent-row"><input type="checkbox" id="grant-eligibility" name="eligibility" value="1" required<?= field_attrs('eligibility', 'grant-eligibility') ?> data-missing="Confirm that you have read the eligibility information."><span>I have reviewed the published eligibility information and confirm that this application is complete and truthful to the best of my knowledge.</span></label><?= field_error('eligibility', 'grant-eligibility') ?>
                    <label class="consent-row"><input type="checkbox" id="grant-consent" name="consent" value="1" required<?= field_attrs('consent', 'grant-consent') ?> data-missing="Tick this box so the grant team can review your application."><span>I consent to the secure storage and review of this information for administration of the FIYFF grant.</span></label><?= field_error('consent', 'grant-consent') ?>
                </div></fieldset>
                <div><button class="button button-primary" data-busy="Submitting…">Submit application</button><p class="small-print">Private and confidential. Applications are available only to authorised grant reviewers.</p></div>
            </form>
            <?php endif; ?>
        </div>
</section>
