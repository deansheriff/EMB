<?php
$footerLinks = [
    ['/about'=>'About', '/services'=>'Services', '/clinics'=>'Clinics', '/fiyff-foundation'=>'Foundation', '/community'=>'Community'],
    ['/events'=>'Events', '/blog'=>'Blog', '/testimonials'=>'Testimonials', '/contact'=>'Contact', '/privacy'=>'Privacy'],
];
$footerName = setting('site_name') === 'Emb Chronicles' ? 'EMB Chronicles' : (string) setting('site_name');
?>
<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <?php if ($logo): ?>
                    <img class="footer-logo" src="<?= e(media_url($logo)) ?>" alt="<?= e($footerName) ?>">
                <?php else: ?>
                    <p class="brand"><span class="brand-dot" aria-hidden="true"></span><span><?= e($footerName) ?></span></p>
                <?php endif; ?>
                <p class="mt-4"><?= e(setting('footer_blurb')) ?></p>
                <address class="mt-4 not-italic">
                    <?= e(setting('address')) ?><br>
                    <a href="tel:<?= e(preg_replace('/[^+0-9]/', '', (string) setting('phone'))) ?>"><?= e(setting('phone')) ?></a><br>
                    <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><br>
                    <?= e(setting('opening_hours')) ?>
                </address>
            </div>
            <nav class="footer-links" aria-label="Footer">
                <?php foreach ($footerLinks as $column => $links): ?>
                    <div>
                        <?php foreach ($links as $href => $label): ?><a href="<?= e(url($href)) ?>"><?= e($label) ?></a><?php endforeach; ?>
                        <?php if ($column === 0 && valid_selar_link($storeUrl)): ?><a href="<?= e($storeUrl) ?>" target="_blank" rel="noopener noreferrer">Shop</a><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>
            <form action="<?= e(url('/newsletter')) ?>" method="post" data-checked-form>
                <?= csrf_field() ?>
                <input type="text" name="website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
                <label for="newsletter-email">Community updates</label>
                <p>Occasional education, events and community opportunities.</p>
                <div>
                    <input id="newsletter-email" data-missing="Enter an email address like name@example.com." name="email" type="email" required placeholder="Email address" autocomplete="email" class="form-control">
                    <button class="button button-primary" data-busy="Joining…">Subscribe</button>
                </div>
            </form>
        </div>
        <div class="colophon">
            <p>© <?= date('Y') ?> <?= e($footerName) ?>. Education and guidance, not emergency or diagnostic medical care.</p>
            <div>
                <button type="button" data-chat-open aria-controls="support-chat-panel" aria-expanded="false">WhatsApp</button>
                <?php foreach (['instagram'=>'Instagram', 'tiktok'=>'TikTok'] as $network=>$label): ?>
                    <?php if (setting($network)): ?><a href="<?= e(setting($network)) ?>" target="_blank" rel="noopener"><?= $label ?></a><?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>
<section class="support-chat" data-support-chat data-whatsapp-url="<?= e(setting('whatsapp')) ?>">
    <div id="support-chat-panel" class="support-chat-panel" role="dialog" aria-labelledby="support-chat-title" aria-hidden="true" hidden inert style="display:none" data-chat-panel>
        <header class="support-chat-header">
            <span class="support-chat-avatar" aria-hidden="true"><?= site_icon('chat') ?></span>
            <div class="min-w-0">
                <h2 id="support-chat-title" class="truncate font-display text-xl font-semibold text-white"><?= e(setting('site_name', 'Emb Chronicles')) ?></h2>
                <p class="mt-1 flex items-center gap-2 text-xs text-white/70">
                    <span class="size-2 shrink-0 rounded-full bg-[#69D391]" aria-hidden="true"></span>
                    WhatsApp · <?= e(setting('opening_hours')) ?>
                </p>
            </div>
            <button type="button" class="support-chat-close" data-chat-close aria-label="Close help panel">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </header>

        <div class="support-chat-scroll">
            <div class="support-chat-intro">
                <p class="font-bold text-wine">Hello, how can we help?</p>
                <p class="mt-1 text-sm leading-6 text-muted">Browse a quick answer or send our team a WhatsApp message.</p>
            </div>

            <section aria-labelledby="support-chat-faq-title">
                <h3 id="support-chat-faq-title" class="support-chat-label">Frequently asked questions</h3>
                <div class="mt-3 space-y-2">
                    <article class="support-chat-faq">
                        <button type="button" class="support-chat-faq-button" aria-expanded="false" aria-controls="support-faq-services" data-chat-faq>
                            <span>What support does Emb Chronicles offer?</span>
                            <svg class="support-chat-faq-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/></svg>
                        </button>
                        <div id="support-faq-services" class="support-chat-faq-answer" hidden>
                            <p>We provide fertility education, one-to-one consultations, community support, events, and information about FIYFF fertility-support programmes.</p>
                            <a href="<?= e(url('/services')) ?>">Explore our services <span aria-hidden="true">→</span></a>
                        </div>
                    </article>

                    <article class="support-chat-faq">
                        <button type="button" class="support-chat-faq-button" aria-expanded="false" aria-controls="support-faq-booking" data-chat-faq>
                            <span>How do I book a consultation?</span>
                            <svg class="support-chat-faq-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/></svg>
                        </button>
                        <div id="support-faq-booking" class="support-chat-faq-answer" hidden>
                            <p>Choose a session on our appointment page, share your preferred date and contact method, then follow the confirmation steps.</p>
                            <a href="<?= e(url('/appointment')) ?>">Book a session <span aria-hidden="true">→</span></a>
                        </div>
                    </article>

                    <article class="support-chat-faq">
                        <button type="button" class="support-chat-faq-button" aria-expanded="false" aria-controls="support-faq-programmes" data-chat-faq>
                            <span>Where can I find events and fertility grants?</span>
                            <svg class="support-chat-faq-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/></svg>
                        </button>
                        <div id="support-faq-programmes" class="support-chat-faq-answer" hidden>
                            <p>Current events, application windows, and eligibility details are published on our Events and FIYFF Foundation pages.</p>
                            <div class="flex flex-wrap gap-x-4 gap-y-1"><a href="<?= e(url('/events')) ?>">View events</a><a href="<?= e(url('/fiyff-foundation')) ?>">About FIYFF</a></div>
                        </div>
                    </article>

                    <article class="support-chat-faq">
                        <button type="button" class="support-chat-faq-button" aria-expanded="false" aria-controls="support-faq-medical" data-chat-faq>
                            <span>Can you diagnose a condition or provide emergency care?</span>
                            <svg class="support-chat-faq-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/></svg>
                        </button>
                        <div id="support-faq-medical" class="support-chat-faq-answer" hidden>
                            <p>No. Our website provides education and guidance, not diagnosis or emergency care. For urgent symptoms, contact a qualified clinician or your local emergency service immediately.</p>
                        </div>
                    </article>

                    <article class="support-chat-faq">
                        <button type="button" class="support-chat-faq-button" aria-expanded="false" aria-controls="support-faq-hours" data-chat-faq>
                            <span>When can I contact the team?</span>
                            <svg class="support-chat-faq-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 8 4 4 4-4"/></svg>
                        </button>
                        <div id="support-faq-hours" class="support-chat-faq-answer" hidden>
                            <p><?= e(setting('opening_hours')) ?>. Messages received outside these hours can be answered when the team returns.</p>
                            <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
                        </div>
                    </article>
                </div>
            </section>

            <section class="mt-6" aria-labelledby="support-chat-links-title">
                <h3 id="support-chat-links-title" class="support-chat-label">Useful information</h3>
                <nav class="support-chat-links" aria-label="Helpful links">
                    <a href="<?= e(url('/appointment')) ?>"><span>Book an appointment</span><span aria-hidden="true">→</span></a>
                    <a href="<?= e(url('/events')) ?>"><span>Events &amp; programmes</span><span aria-hidden="true">→</span></a>
                    <a href="<?= e(url('/community')) ?>"><span>Join our community</span><span aria-hidden="true">→</span></a>
                    <a href="<?= e(url('/contact')) ?>"><span>Other contact options</span><span aria-hidden="true">→</span></a>
                </nav>
                <p class="mt-4 rounded-xl bg-blush/60 px-4 py-3 text-xs leading-5 text-muted">Please avoid sending sensitive medical records over WhatsApp. Use the protected application or contact forms where provided.</p>
            </section>
        </div>

        <form class="support-chat-composer" action="<?= e(setting('whatsapp')) ?>" method="get" target="_blank" data-chat-form>
            <label for="support-chat-message">Send us a message</label>
            <textarea id="support-chat-message" name="text" rows="3" maxlength="600" placeholder="Hello Emb Chronicles, I’d like to ask about…" data-chat-message></textarea>
            <button type="submit">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.5 11.6a8.5 8.5 0 0 1-12.56 7.47L3.5 20.5l1.45-4.27A8.5 8.5 0 1 1 20.5 11.6Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.35 7.9c.18-.42.38-.43.62-.44h.53c.16 0 .33.05.42.3l.72 1.74c.07.2.04.36-.08.53l-.55.7c-.13.16-.1.31-.02.45.5.87 1.2 1.58 2.07 2.08.16.09.3.1.44-.06l.72-.84c.14-.17.32-.2.5-.13l1.83.86c.2.1.28.24.25.46-.1.62-.42 1.2-.9 1.6-.47.39-1.1.57-1.7.43-1.04-.23-2.4-.77-3.85-2.05-1.17-1.04-1.96-2.2-2.3-3.2-.31-.9-.02-1.7.35-2.43Z"/>
                </svg>
                Chat on WhatsApp
            </button>
        </form>
    </div>

    <button type="button" class="support-chat-launcher" data-chat-toggle aria-expanded="false" aria-controls="support-chat-panel" aria-label="Open WhatsApp help">
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.5 11.6a8.5 8.5 0 0 1-12.56 7.47L3.5 20.5l1.45-4.27A8.5 8.5 0 1 1 20.5 11.6Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.35 7.9c.18-.42.38-.43.62-.44h.53c.16 0 .33.05.42.3l.72 1.74c.07.2.04.36-.08.53l-.55.7c-.13.16-.1.31-.02.45.5.87 1.2 1.58 2.07 2.08.16.09.3.1.44-.06l.72-.84c.14-.17.32-.2.5-.13l1.83.86c.2.1.28.24.25.46-.1.62-.42 1.2-.9 1.6-.47.39-1.1.57-1.7.43-1.04-.23-2.4-.77-3.85-2.05-1.17-1.04-1.96-2.2-2.3-3.2-.31-.9-.02-1.7.35-2.43Z"/>
        </svg>
        <span class="sr-only" data-chat-launcher-label>Chat with us</span>
    </button>
</section>
