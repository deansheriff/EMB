<div class="wrap page-head">
    <div class="stories">
        <h1 class="page-title">From people we have supported</h1>
        <?php if ($testimonials): ?>
            <?php foreach ($testimonials as $testimonial): ?>
                <figure>
                    <blockquote>“<?= e($testimonial['quote']) ?>”</blockquote>
                    <figcaption><?= e($testimonial['client_name']) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="lead">No stories have been published yet. Yours could be the first.</p>
        <?php endif; ?>

        <section class="share-story" id="share">
            <h2 class="section-heading">Share your story</h2>
            <?php if (isset($_GET['sent'])): ?>
                <div class="success-panel mt-6"><p class="font-bold">Thank you for sharing your story.</p><p class="mt-2"><?= $autoApprove ? 'It is now visible on this page.' : 'An administrator will review it before publication.' ?></p></div>
            <?php elseif ($submissionsEnabled): ?>
                <form method="post" action="<?= e(url('/testimonials')) ?>" class="mt-8 space-y-6" data-checked-form>
                    <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <?= csrf_field() ?>
                    <div class="form-field"><label for="testimonial-name">Your name <span>*</span></label><input<?= field_attrs('client_name', 'testimonial-name') ?> data-missing="Enter your name." class="form-control" id="testimonial-name" name="client_name" maxlength="190" value="<?= e(old('client_name')) ?>" autocomplete="name" required><?= field_error('client_name', 'testimonial-name') ?></div>
                    <div class="form-field"><label for="testimonial-email">Email <span>*</span></label><input<?= field_attrs('email', 'testimonial-email', 'testimonial-email-help') ?> data-missing="Enter an email address like name@example.com." class="form-control" type="email" id="testimonial-email" name="email" value="<?= e(old('email')) ?>" autocomplete="email" required><p class="field-help" id="testimonial-email-help">Used for administration only; never shown publicly.</p><?= field_error('email', 'testimonial-email') ?></div>
                    <div class="form-field"><label for="testimonial-quote">Your story <span>*</span></label><textarea<?= field_attrs('quote', 'testimonial-quote') ?> data-missing="Write between 20 and 1,000 characters." class="form-control min-h-40" id="testimonial-quote" name="quote" minlength="20" maxlength="1000" required><?= e(old('quote')) ?></textarea><?= field_error('quote', 'testimonial-quote') ?></div>
                    <label class="consent-row"><input type="checkbox" id="testimonial-consent" name="consent" value="1" required<?= field_attrs('consent', 'testimonial-consent') ?> data-missing="Tick this box so we can review and publish your story."><span>I agree that EMB Chronicles may review and publish this story with my display name.</span></label><?= field_error('consent', 'testimonial-consent') ?>
                    <button class="button button-primary" data-busy="Sending…">Send your story</button>
                </form>
            <?php else: ?>
                <p class="lead">Public submissions are currently paused. Please contact the team if you would like to share feedback.</p>
            <?php endif; ?>
        </section>
    </div>
</div>
