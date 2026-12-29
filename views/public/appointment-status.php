<?php
$payment = (string) $appointment['payment_status'];
$paid = $payment === 'paid';
$scheduled = $appointment['status'] === 'scheduled' && $appointment['scheduled_at'];
$closed = in_array($appointment['status'], ['cancelled', 'completed'], true) || $payment === 'refunded';
$payable = !$paid && !$closed && $paymentAvailable && $payment !== 'not_required' && (int) $appointment['amount_due'] > 0;
[$heading, $summary] = match (true) {
    $appointment['status'] === 'cancelled' => ['This booking is cancelled', 'Contact us with your booking reference if you would like to arrange a new session.'],
    $payment === 'refunded' => ['Your payment was refunded', 'Contact us with your booking reference if you have any questions.'],
    $appointment['status'] === 'completed' => ['Your session is complete', 'Thank you for talking with us. Keep your booking reference for any follow-up.'],
    (bool) $scheduled => ['Your session is confirmed', 'The date and time are below. Keep your booking reference for any follow-up.'],
    $paid => ['Payment verified', 'We will contact you to confirm the final date and time.'],
    $payment === 'not_required' => ['Your request is received', 'We will contact you to confirm the final date and time.'],
    default => ['Complete your booking', 'Your payment is not complete yet. Keep your booking reference for any follow-up.'],
};
$facts = array_filter([
    'Booking reference' => $appointment['booking_code'],
    'Session' => $appointment['consultation_type'],
    'Confirmed schedule' => $scheduled ? format_date($appointment['scheduled_at'], 'j F Y, g:i A') : '',
    'Preferred date' => $appointment['preferred_date'] ? format_date($appointment['preferred_date'], 'j F Y') : 'Flexible',
    'Preferred time' => $appointment['preferred_time'] ? substr($appointment['preferred_time'], 0, 5) : 'Flexible',
    'Amount' => (int) $appointment['amount_due'] > 0 ? format_money((int) $appointment['amount_due'], $appointment['currency']) : '',
    'Booking status' => ucfirst(str_replace('_', ' ', (string) $appointment['status'])),
    'Payment' => ucfirst(str_replace('_', ' ', $payment)),
]);
?>
<section class="page-head">
    <div class="wrap">
        <h1 class="page-title"><?= e($heading) ?></h1>
        <p class="lead"><?= e($summary) ?></p>
    </div>
</section>

<section class="wrap band-end with-aside">
    <div>
        <dl class="facts">
            <?php foreach ($facts as $label => $value): ?><div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?>
        </dl>
        <?php if ($payable): ?>
            <div class="quiet-panel mt-8">
                <h2 class="split-title"><?= $payment === 'pending' ? 'Payment is still pending' : 'Your payment is not complete' ?></h2>
                <p class="mt-3">Open a new secure Paystack checkout below. If you have already paid, wait a moment and refresh before trying again.</p>
                <form method="post" action="<?= e(url('/appointment/pay/' . $appointment['booking_code'])) ?>" class="intro-links" data-checked-form>
                    <?= csrf_field() ?>
                    <button class="button button-primary" data-busy="Opening checkout…">Pay <?= e(format_money((int) $appointment['amount_due'], $appointment['currency'])) ?> securely</button>
                    <a class="button button-outline" href="<?= e(url(request_path())) ?>">Refresh status</a>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <aside>
        <?php if (!$closed && !$scheduled): ?>
        <h2 class="split-title">What happens next</h2>
        <ol class="numbered">
            <?php if ($payable): ?><li>Your payment is verified with Paystack.</li><?php endif; ?>
            <li>The team reviews your preferred timing.</li>
            <li>You receive the confirmed schedule by your preferred contact method.</li>
        </ol>
        <?php endif; ?>
        <p class="mt-6 text-muted">Need help? Contact us with your booking reference.</p>
        <a class="button button-outline mt-5" href="<?= e(url('/contact')) ?>">Contact support</a>
    </aside>
</section>
