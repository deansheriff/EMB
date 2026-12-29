<?php
$address = trim((string) setting('address'));
$phone = trim((string) setting('phone'));
$email = trim((string) setting('email'));
$hours = trim((string) setting('opening_hours'));
$whatsapp = trim((string) setting('whatsapp'));
?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title">You don’t have to figure it out alone.</h1>
        <p class="lead">Send a message for general questions, consultation guidance, community information or FIYFF enquiries.</p>
    </div>
</section>

<section class="wrap band ruled with-aside">
    <div>
        <?php if (isset($_GET['sent'])): ?>
            <div class="success-panel"><h2 class="section-heading">Message received</h2><p class="mt-3">Thank you for reaching out. Keep an eye on the email or phone number you provided.</p></div>
        <?php else: ?>
        <form method="post" action="<?= e(url('/contact')) ?>" class="form-grid" data-checked-form>
            <?= csrf_field() ?>
            <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="form-field md:col-span-2"><label for="contact-name">Full name <span>*</span></label><input<?= field_attrs('name', 'contact-name') ?> data-missing="Enter your full name." class="form-control" id="contact-name" name="name" value="<?= e(old('name')) ?>" required autocomplete="name"><?= field_error('name', 'contact-name') ?></div>
            <div class="form-field"><label for="contact-email">Email <span>*</span></label><input<?= field_attrs('email', 'contact-email') ?> data-missing="Enter an email address like name@example.com." class="form-control" id="contact-email" name="email" value="<?= e(old('email')) ?>" type="email" required autocomplete="email"><?= field_error('email', 'contact-email') ?></div>
            <div class="form-field"><label for="contact-phone">Phone / WhatsApp</label><input class="form-control" id="contact-phone" name="phone" value="<?= e(old('phone')) ?>" type="tel" autocomplete="tel"></div>
            <div class="form-field md:col-span-2"><label for="contact-topic">What can we help with?</label><select class="form-control" id="contact-topic" name="topic"><option value="">Select a topic</option><?php foreach (['Fertility consultation','Events','FIYFF Foundation fertility grants','STEM career community','Trying-to-conceive (TTC) community','Other'] as $item): ?><option <?= old('topic') === $item ? 'selected' : '' ?>><?= e($item) ?></option><?php endforeach; ?></select></div>
            <div class="form-field md:col-span-2"><label for="contact-message">Message <span>*</span></label><textarea<?= field_attrs('message', 'contact-message') ?> data-missing="Write a message of at least 15 characters." class="form-control min-h-40" id="contact-message" name="message" required minlength="15"><?= e(old('message')) ?></textarea><?= field_error('message', 'contact-message') ?></div>
            <label class="consent-row md:col-span-2"><input type="checkbox" id="contact-consent" name="consent" value="1" required<?= field_attrs('consent', 'contact-consent') ?> data-missing="Tick this box so we can reply to you."><span>I agree that my information may be stored and used to respond to this enquiry.</span></label><?= field_error('consent', 'contact-consent') ?>
            <div class="md:col-span-2">
                <button class="button button-primary" data-busy="Sending…">Send message</button>
                <p class="small-print">Please do not send urgent medical information. In an emergency, contact local emergency services.</p>
            </div>
        </form>
        <?php endif; ?>
    </div>
    <aside>
        <dl class="facts stacked">
            <?php if ($phone !== ''): ?><div><dt>WhatsApp or call</dt><dd><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', $phone)) ?>"><?= e($phone) ?></a></dd></div><?php endif; ?>
            <?php if ($email !== ''): ?><div><dt>Email</dt><dd><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></dd></div><?php endif; ?>
            <?php if ($address !== ''): ?><div><dt>Address</dt><dd><?= e($address) ?><br><a class="plain-link mt-2" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($address)) ?>" target="_blank" rel="noopener noreferrer">Get directions</a></dd></div><?php endif; ?>
            <?php if ($hours !== ''): ?><div><dt>Opening hours</dt><dd><?= e($hours) ?></dd></div><?php endif; ?>
        </dl>
        <?php if ($whatsapp !== ''): ?><a class="button button-outline mt-7" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a><?php endif; ?>
    </aside>
</section>
