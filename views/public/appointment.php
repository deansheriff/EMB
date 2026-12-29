<?php
$selectedAppointmentType = (string) old('appointment_type_id');
if ($selectedAppointmentType === '' && !empty($_GET['service'])) {
    foreach ($appointmentTypes as $candidateType) {
        if (strcasecmp((string) $candidateType['name'], trim((string) $_GET['service'])) === 0) {
            $selectedAppointmentType = (string) $candidateType['id'];
            break;
        }
    }
}
?>
<?php $bookable = !isset($_GET['sent']) && $availability['enabled'] && $availability['slots'] && $appointmentTypes; ?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title">Let’s make your next step clearer</h1>
        <p class="lead">Choose a session and an available time.<?php if ($paymentsEnabled): ?> Paid sessions continue to secure Paystack checkout.<?php endif; ?></p>
    </div>
</section>

<section class="wrap band ruled <?= $bookable ? 'with-aside booking' : '' ?>">
        <div>
            <?php if (isset($_GET['sent'])): ?>
                <div class="success-panel"><h2 class="section-heading">Request received</h2><p class="mt-3">We will use the contact details you provided to confirm a date and time.</p><a class="button button-outline mt-6" href="<?= e(url('/services')) ?>">Explore services</a></div>
            <?php elseif (!$bookable): ?>
                <h2 class="section-heading">Online booking is temporarily paused</h2><p class="lead">Please contact the team and we will help you arrange a suitable time.</p><div class="intro-links"><a class="button button-primary" href="<?= e(url('/contact')) ?>">Contact the team</a></div>
            <?php else: ?>
            <form method="post" action="<?= e(url('/appointment')) ?>" class="ruled-steps" id="booking-form" data-checked-form>
                <?= csrf_field() ?>
                <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
                <fieldset data-field-group><legend class="form-section-title">Choose your session</legend><div class="mt-5 grid gap-3">
                    <?php foreach ($appointmentTypes as $appointmentType): ?>
                        <?php $priceLabel = (int) $appointmentType['price'] > 0 ? format_money((int) $appointmentType['price'], $appointmentType['currency']) : 'No fee'; ?>
                        <label class="choice-card">
                            <input type="radio" name="appointment_type_id" value="<?= (int) $appointmentType['id'] ?>" data-appointment-type-option data-name="<?= e($appointmentType['name']) ?>" data-price="<?= (int) $appointmentType['price'] ?>" data-price-label="<?= e($priceLabel) ?>" <?= $selectedAppointmentType === (string) $appointmentType['id'] ? 'checked' : '' ?> required<?= field_attrs('appointment_type_id', 'appointment-type') ?> data-error-id="appointment-type-error" data-missing="Choose a session.">
                            <span><strong class="block"><?= e($appointmentType['name']) ?></strong><?php if ($appointmentType['description']): ?><small><?= e($appointmentType['description']) ?></small><?php endif; ?></span>
                            <b><?= e($priceLabel) ?></b>
                        </label>
                    <?php endforeach; ?>
                </div><?= field_error('appointment_type_id', 'appointment-type') ?></fieldset>
                <fieldset data-field-group data-appointment-availability data-slots="<?= e(json_encode($availability['slots'], JSON_THROW_ON_ERROR)) ?>" data-blocked-dates="<?= e(json_encode($availability['blocked_dates'], JSON_THROW_ON_ERROR)) ?>" data-bookings="<?= e(json_encode($availability['bookings'], JSON_THROW_ON_ERROR)) ?>" data-daily-limit="<?= (int) $availability['daily_limit'] ?>" data-minimum-timestamp="<?= e($availability['minimum_timestamp']) ?>" data-old-slot="<?= e(old('availability_slot_id')) ?>">
                    <legend class="form-section-title">Choose an available time</legend>
                    <div class="booking-picker" data-calendar role="group" aria-label="Date and time" aria-describedby="booking-time-error" hidden>
                        <div>
                            <div class="calendar-head">
                                <strong data-calendar-month aria-live="polite"></strong>
                                <button type="button" data-month-prev aria-label="Previous month"><?= site_icon('back') ?></button>
                                <button type="button" data-month-next aria-label="Next month"><?= site_icon('arrow') ?></button>
                            </div>
                            <div class="calendar-grid" data-days></div>
                        </div>
                        <div>
                            <p class="font-semibold">Available times · <?= e(date('T')) ?></p>
                            <p class="mt-2 mb-4" data-selected-day>Choose a date</p>
                            <p class="sr-only" data-availability-message aria-live="polite"></p>
                            <div data-time-options role="group" aria-label="Available times"></div>
                        </div>
                    </div>
                    <?php // The calendar fills these in and hides them. ?>
                    <div class="mt-5 form-grid" data-date-fields>
                        <div class="form-field"><label for="preferred-date">Appointment date <span>*</span></label><input class="form-control" type="date" id="preferred-date" name="preferred_date" value="<?= e(old('preferred_date')) ?>" min="<?= e($availability['min_date']) ?>" max="<?= e($availability['max_date']) ?>" required<?= field_attrs('preferred_date', 'booking-time') ?> data-error-id="booking-time-error" data-missing="Choose a date and time."></div>
                        <div class="form-field"><label for="availability-slot">Available time <span>*</span></label><select class="form-control" id="availability-slot" name="availability_slot_id" required disabled<?= field_attrs('availability_slot_id', 'booking-time') ?> data-error-id="booking-time-error" data-missing="Choose a time."><option value="">Choose a date first</option></select></div>
                    </div>
                    <p class="field-help mt-3">Book up to <?= (int) $availability['window_days'] ?> days ahead, with at least <?= (int) $availability['notice_hours'] ?> hours’ notice.</p>
                    <?= field_error('preferred_date', 'booking-time') ?: field_error('availability_slot_id', 'booking-time') ?>
                </fieldset>
                <fieldset><legend class="form-section-title">Your details</legend><div class="mt-5 form-grid">
                    <div class="form-field"><label for="appointment-name">Full name <span>*</span></label><input<?= field_attrs('name', 'appointment-name') ?> data-missing="Enter your full name." class="form-control" id="appointment-name" name="name" value="<?= e(old('name')) ?>" required autocomplete="name"><?= field_error('name', 'appointment-name') ?></div>
                    <div class="form-field"><label for="appointment-email">Email <span>*</span></label><input<?= field_attrs('email', 'appointment-email') ?> data-missing="Enter an email address like name@example.com." class="form-control" type="email" id="appointment-email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email"><?= field_error('email', 'appointment-email') ?></div>
                    <div class="form-field"><label for="appointment-phone">Phone / WhatsApp <span>*</span></label><input<?= field_attrs('phone', 'appointment-phone') ?> data-missing="Enter a phone or WhatsApp number." class="form-control" id="appointment-phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" required autocomplete="tel"><?= field_error('phone', 'appointment-phone') ?></div>
                    <div class="form-field"><label for="preferred-contact">Preferred contact method <span>*</span></label><select<?= field_attrs('preferred_contact', 'preferred-contact') ?> data-missing="Choose how we should contact you." class="form-control" id="preferred-contact" name="preferred_contact" required><option value="">Choose one</option><option <?= old('preferred_contact') === 'WhatsApp' ? 'selected' : '' ?>>WhatsApp</option><option <?= old('preferred_contact') === 'Email' ? 'selected' : '' ?>>Email</option><option <?= old('preferred_contact') === 'Phone call' ? 'selected' : '' ?>>Phone call</option></select><?= field_error('preferred_contact', 'preferred-contact') ?></div>
                    <div class="form-field md:col-span-2"><label for="appointment-message">What would you like support with?</label><textarea class="form-control min-h-36" id="appointment-message" name="message"><?= e(old('message')) ?></textarea></div>
                </div></fieldset>
                <label class="consent-row"><input type="checkbox" id="appointment-consent" name="consent" value="1" required<?= field_attrs('consent', 'appointment-consent') ?> data-missing="Tick this box so we can arrange your session."><span>I consent to the storage and use of this information to arrange my requested session.</span></label><?= field_error('consent', 'appointment-consent') ?>
            </form>
            <?php endif; ?>
        </div>
        <?php if ($bookable): ?>
        <aside class="quiet-panel">
            <h2 class="split-title" data-session-summary>Select a session</h2>
            <dl class="facts">
                <div><dt>When</dt><dd data-booking-when>Choose a date</dd></div>
                <div><dt>Total</dt><dd data-appointment-price>Choose a session</dd></div>
            </dl>
            <p class="mt-4 text-muted" data-appointment-payment-note>Select an appointment type to see its fee and payment step.</p>
            <button class="button button-primary mt-6 w-full" form="booking-form" data-appointment-submit data-payments-enabled="<?= $paymentsEnabled ? '1' : '0' ?>">Choose a session to continue</button>
            <?php if ($paymentsEnabled): ?><p class="small-print">EMB Chronicles does not receive or store your card details.</p><?php endif; ?>
        </aside>
        <?php endif; ?>
</section>

<section class="wrap band-end">
    <h2 class="sr-only">Before your session</h2>
    <div class="divided">
        <div><h3>What to expect</h3><p>A focused, judgment-free conversation: your questions, clear language for clinical and laboratory terms, and a practical list of next steps.</p></div>
        <div><h3>What to prepare</h3><p>Bring the questions, reports, timelines or career background you would like to discuss. Do not upload sensitive records through this form.</p></div>
        <div><h3>Important care note</h3><p>Sessions provide education and guidance. They are not emergency care and do not replace a licensed clinician.</p></div>
    </div>
</section>
