USE emb_chronicles;

INSERT INTO admins (name, email, password_hash, role)
VALUES ('EMB Administrator', 'admin@embchronicles.com', '$2y$10$A502e1h/u/FBxhkUjpb2zeu/j.rkWT.gUGUL0.lfhSdWYhkK2OPKq', 'admin')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO roles (name, slug, description, is_system, is_super) VALUES
('Super Administrator', 'super-administrator', 'Unrestricted access to every administration feature, including users and roles.', 1, 1),
('Content Manager', 'content-manager', 'Manages public content, services, events, blog posts, hero slides, and testimonials.', 1, 0),
('Client Services', 'client-services', 'Manages enquiries, appointments, payment records, and email delivery history.', 1, 0),
('Grant Reviewer', 'grant-reviewer', 'Reviews and manages FIYFF grant applications.', 1, 0)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), is_system = VALUES(is_system), is_super = VALUES(is_super);

INSERT INTO permissions (slug, name, group_name, description) VALUES
('dashboard.view', 'View dashboard', 'General', 'Open the admin dashboard and see permitted summaries.'),
('events.manage', 'Manage events', 'Content', 'Create, update, publish, and delete events.'),
('services.manage', 'Manage services', 'Content', 'Create, update, publish, and delete services.'),
('heroes.manage', 'Manage hero slides', 'Content', 'Manage homepage hero slides and media.'),
('testimonials.manage', 'Manage testimonials', 'Content', 'Create, update, show, and hide testimonials.'),
('blog.manage', 'Manage blog posts', 'Content', 'Create, update, publish, and delete blog posts.'),
('content.manage', 'Manage page content', 'Content', 'Edit managed page sections and supporting media.'),
('grants.manage', 'Manage grant forms and applications', 'Programs', 'Create grant forms, review applications, access protected documents, and assign reviewers.'),
('contacts.manage', 'Manage contact submissions', 'Client Services', 'Read, archive, and delete contact submissions.'),
('appointments.manage', 'Manage appointments', 'Client Services', 'Manage bookings, payment history, scheduling, and client updates.'),
('email_log.view', 'View email log', 'Client Services', 'Review transactional email delivery history and failures.'),
('branding.manage', 'Manage branding', 'Content', 'Change the site logo and the default social sharing image.'),
('settings.manage', 'Manage site settings', 'Configuration', 'Manage branding, SMTP, Paystack, and global settings.'),
('users.manage', 'Manage administrators', 'Access Control', 'Create, update, activate, and deactivate admin users.'),
('roles.manage', 'Manage roles', 'Access Control', 'Create roles and assign permissions within the current administrator’s authority.')
ON DUPLICATE KEY UPDATE name = VALUES(name), group_name = VALUES(group_name), description = VALUES(description);

INSERT IGNORE INTO admin_roles (admin_id, role_id)
SELECT a.id, r.id FROM admins a JOIN roles r ON r.slug = 'super-administrator'
WHERE a.email = 'admin@embchronicles.com';

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'content-manager' AND p.slug IN
('dashboard.view','events.manage','services.manage','heroes.manage','testimonials.manage','blog.manage','content.manage','branding.manage');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'client-services' AND p.slug IN
('dashboard.view','contacts.manage','appointments.manage','email_log.view');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'grant-reviewer' AND p.slug IN ('dashboard.view','grants.manage');

INSERT INTO site_settings (`key`, `value`, `type`) VALUES
('site_name', 'Emb Chronicles', 'text'),
('tagline', 'Fertility Education', 'text'),
('phone', '+234 707 587 0272', 'text'),
('whatsapp', 'https://wa.me/2347075870272', 'url'),
('email', 'info@embchronicles.com', 'email'),
('address', 'Suite 05 Femi Kila Street, Lento Aluminum, Lifecamp, Abuja', 'text'),
('opening_hours', 'Monday–Friday, 09:00–17:00', 'text'),
('instagram', 'https://instagram.com/emb_chronicles', 'url'),
('tiktok', 'https://tiktok.com/@emb_chronicles', 'url'),
('footer_blurb', 'Fertility education that is accessible, compassionate, and science-driven for everyone who needs it.', 'textarea'),
('stats_members', '4000', 'number'),
('stats_families', '0', 'number'),
('logo_path', '', 'image'),
('default_meta_title', 'Emb Chronicles — Fertility Education', 'text'),
('default_meta_description', 'Clear, compassionate fertility education, consultation, community support, and STEM career mentorship.', 'textarea'),
('social_share_image', '', 'image'),
('social_share_image_alt', '', 'text'),
('appointment_booking_enabled', '1', 'boolean'),
('appointment_booking_window_days', '60', 'number'),
('appointment_min_notice_hours', '24', 'number'),
('appointment_daily_limit', '6', 'number'),
('maintenance_enabled', '0', 'boolean'),
('maintenance_title', 'We are making the website better', 'text'),
('maintenance_message', 'The public website is temporarily unavailable while an update is completed. Please check back shortly.', 'textarea'),
('maintenance_end_at', '', 'datetime'),
('deployment_status_message', 'All website services are operational.', 'text'),
('deployment_status_url', '', 'url'),
('smtp_enabled', '0', 'boolean'),
('smtp_host', '', 'text'),
('smtp_port', '587', 'number'),
('smtp_encryption', 'tls', 'text'),
('smtp_username', '', 'text'),
('smtp_password', '', 'secret'),
('smtp_from_email', 'info@embchronicles.com', 'email'),
('smtp_from_name', 'Emb Chronicles', 'text'),
('smtp_reply_to', 'info@embchronicles.com', 'email'),
('smtp_admin_email', 'info@embchronicles.com', 'email'),
('email_confirmations_enabled', '1', 'boolean'),
('paystack_enabled', '0', 'boolean'),
('paystack_public_key', '', 'text'),
('paystack_secret_key', '', 'secret'),
('paystack_currency', 'NGN', 'text'),
('appointment_fee', '0.00', 'money'),
('appointment_types_migration', '1', 'boolean'),
('testimonial_submissions_enabled', '1', 'boolean'),
('testimonial_auto_approve', '0', 'boolean'),
('content_features_migration', '1', 'boolean'),
('security_hardening_migration', '1', 'boolean')
ON DUPLICATE KEY UPDATE
`value` = IF(
  site_settings.`key` IN (
    'smtp_enabled','smtp_host','smtp_port','smtp_encryption','smtp_username','smtp_password',
    'smtp_from_email','smtp_from_name','smtp_reply_to','smtp_admin_email','email_confirmations_enabled',
    'paystack_enabled','paystack_public_key','paystack_secret_key','paystack_currency','appointment_fee',
    'appointment_booking_enabled','appointment_booking_window_days','appointment_min_notice_hours','appointment_daily_limit',
    'maintenance_enabled','maintenance_title','maintenance_message','maintenance_end_at','deployment_status_message','deployment_status_url',
    'testimonial_submissions_enabled','testimonial_auto_approve'
  ),
  site_settings.`value`,
  VALUES(`value`)
),
`type` = VALUES(`type`);

INSERT INTO appointment_types (name, description, price, currency, sort_order, is_active) VALUES
('Fertility and Treatment Consultation', 'Personalized guidance concerning fertility challenges, IVF, IUI, treatment preparation, previous treatment experiences and understanding your next steps.', 5000000, 'NGN', 1, 1),
('PGT Consultation', 'Personalized guidance on Preimplantation Genetic Testing (PGT), including the process, timeline, expectations and questions relating to your treatment.', 5000000, 'NGN', 2, 1),
('Embryology Career Consultation', 'Career guidance for science graduates and healthcare professionals interested in clinical embryology, training pathways and career development.', 2500000, 'NGN', 3, 1),
('TTC Community', 'A supportive community for women navigating fertility challenges and trying to conceive.', 0, 'NGN', 4, 1),
('General Enquiry or Partnership', 'Contact EMB Chronicles with a general question or to discuss a partnership.', 0, 'NGN', 5, 1)
ON DUPLICATE KEY UPDATE
description = VALUES(description), price = VALUES(price), currency = VALUES(currency),
sort_order = VALUES(sort_order), is_active = VALUES(is_active);

INSERT INTO appointment_availability_slots (weekday, start_time, duration_minutes, capacity, is_active) VALUES
(1, '10:00:00', 60, 1, 1), (1, '12:00:00', 60, 1, 1), (1, '14:00:00', 60, 1, 1),
(2, '10:00:00', 60, 1, 1), (2, '12:00:00', 60, 1, 1), (2, '14:00:00', 60, 1, 1),
(3, '10:00:00', 60, 1, 1), (3, '12:00:00', 60, 1, 1), (3, '14:00:00', 60, 1, 1),
(4, '10:00:00', 60, 1, 1), (4, '12:00:00', 60, 1, 1), (4, '14:00:00', 60, 1, 1),
(5, '10:00:00', 60, 1, 1), (5, '12:00:00', 60, 1, 1), (5, '14:00:00', 60, 1, 1)
ON DUPLICATE KEY UPDATE weekday = VALUES(weekday);

INSERT INTO hero_slides
(image_path, image_alt, headline, subheading, cta_label, cta_link, secondary_label, secondary_link, sort_order, is_active)
VALUES
('/assets/images/hero-consultation.webp', 'A couple talking with a fertility educator at a round table', 'Fulfilling your dreams of parenthood with clearer decisions', 'Practical fertility education and focused consultation for the questions that matter to your journey.', 'Book a session', '/appointment', 'How we help', '/services', 1, 1),
('/assets/images/thread-graduates.jpg', 'Two science graduates working together in a laboratory', 'Easy guidance to begin a career in Assisted Reproduction Technology', 'Have your questions answered as a STEM graduate looking to practice in the Assisted Reproduction Technology field.', 'Make an appointment', '/appointment', 'Explore our support', '/services', 2, 1),
('/assets/images/thread-educator.jpg', 'A fertility educator going through notes with a client', 'Complex cases, focused solutions', 'Understand your options, prepare better questions, and move through treatment with more confidence.', 'Make an appointment', '/appointment', 'Learn about us', '/about', 3, 1)
ON DUPLICATE KEY UPDATE headline = VALUES(headline);

INSERT INTO services
(title, slug, excerpt, description, cover_image, cover_alt, sort_order, is_pinned, status, seo_title, seo_description)
VALUES
('Consultations and IVF Overview', 'consultations-and-ivf-overview',
 'Personalized sessions focused on understanding test results, embryo grading, treatment timelines, and laboratory processes.',
 '<h2>Make the science easier to navigate</h2><p>Your fertility journey can arrive with unfamiliar terms, rushed appointments, and results that are difficult to place in context. This session creates room to slow down, organise your questions, and understand the science behind the next conversation with your clinical team.</p><h3>What we can explore together</h3><ul><li>IVF and ICSI treatment pathways</li><li>Laboratory reports and embryo grading</li><li>Questions to take into your next clinic visit</li><li>Treatment timelines and decision points</li></ul><p><strong>Please note:</strong> EMB Chronicles provides education and guidance. Sessions do not replace diagnosis or treatment from a licensed medical team.</p>',
 '/assets/images/thread-educator.jpg',
 'A fertility educator going through notes with a client', 1, 1, 'published',
 'IVF Overview Consultation | Emb Chronicles',
 'A personal fertility education session covering IVF timelines, test results, embryo grading, and laboratory processes.'),
('Fertility Education & IVF Clarity', 'fertility-education-and-ivf-clarity',
 'Structured education around IVF, ICSI, IUI, genetic screening, donor conception, and surrogacy.',
 '<h2>Clear explanations for complex treatment options</h2><p>Understanding fertility treatment should not feel inaccessible. We explain what common assisted-reproduction options involve, the language you may hear, and the questions worth asking.</p><ul><li>IVF, ICSI, and IUI</li><li>Genetic screening</li><li>Donor conception</li><li>Surrogacy pathways</li></ul>',
 '/assets/images/thread-graduates.jpg',
 'Two scientists working at a microscope in a laboratory', 2, 1, 'published',
 'Fertility Education and IVF Clarity | Emb Chronicles',
 'Plain-language fertility education covering assisted reproduction and treatment options.'),
('Strategic Clinic Guidance', 'strategic-clinic-guidance',
 'Start from stronger questions when choosing a fertility clinic and evaluating the information presented to you.',
 '<h2>Begin your journey on solid ground</h2><p>We help you understand the factors worth considering when choosing a clinic, reviewing success-rate claims, and preparing for an initial consultation.</p>',
 '/assets/images/thread-conversation.jpg',
 'Two women talking through options on a sofa', 3, 1, 'published',
 'Strategic Fertility Clinic Guidance | Emb Chronicles',
 'Guidance for evaluating fertility clinics and preparing informed questions.'),
('Clinic Journey Advocacy', 'clinic-journey-advocacy',
 'Identify gaps, clarify rushed explanations, and prepare more productive conversations with your medical team.',
 '<h2>Never be left with avoidable unanswered questions</h2><p>We help you review the parts of your treatment plan that felt rushed or unclear, then organise the questions you want to raise with your clinic.</p>',
 '/assets/images/thread-reflection.jpg',
 'A woman looking out of a window', 4, 0, 'published',
 'Clinic Journey Advocacy | Emb Chronicles',
 'Support for clearer, more productive fertility-clinic conversations.'),
('The Safe Space Consultation', 'the-safe-space-consultation',
 'A judgment-free session to discuss fears, options, results, and the questions you have not had space to ask.',
 '<h2>A calm place for your questions</h2><p>We are not only looking at charts. We create a compassionate, informed space for the human part of the fertility journey.</p>',
 '/assets/images/thread-circle.jpg',
 'Women talking together in a sunlit living room', 5, 0, 'published',
 'Safe Space Fertility Consultation | Emb Chronicles',
 'A judgment-free fertility education and support session.')
ON DUPLICATE KEY UPDATE title = VALUES(title), excerpt = VALUES(excerpt), description = VALUES(description);

INSERT INTO events
(title, slug, excerpt, description, event_date, event_end, location_mode, location, event_type, external_link, cover_image, cover_alt, is_featured, status, seo_title, seo_description)
VALUES
('FIYFF Fertility Support Grant', 'fiyff-fertility-support-grant',
 'A ₦500,000 fertility support grant from the Fatima Ibrahim Yakubu Fertility Foundation.',
 '<h2>About the support grant</h2><p>The FIYFF Fertility Support Grant is designed to provide practical financial support to an eligible couple navigating fertility care.</p><h3>Before you apply</h3><ul><li>Read the eligibility requirements carefully.</li><li>Prepare the information requested in the application.</li><li>Submit one complete application before the deadline.</li></ul><p>Meeting the eligibility criteria does not guarantee selection. Every submission is reviewed with care and privacy.</p>',
 '2026-07-01 12:00:00', '2026-11-15 17:00:00', 'hybrid', 'Abuja and online',
 'Grant Program', '/grant-application/fiyff-fertility-support-grant',
 '/assets/images/thread-outreach.jpg',
 'A community outreach discussion in an outdoor courtyard', 1, 'published',
 'FIYFF ₦500,000 Fertility Support Grant',
 'Review eligibility and apply for the FIYFF Fertility Support Grant.'),
('TTC Community Conversation', 'ttc-community-conversation',
 'A guided conversation where science, empathy, and real fertility experiences meet.',
 '<p>Join a moderated community conversation created for honest questions, practical learning, and compassionate support.</p>',
 '2026-09-05 18:00:00', '2026-09-05 19:30:00', 'online', 'Online',
 'Community Event', '', '/assets/images/thread-circle.jpg',
 'Women talking together in a sunlit living room', 1, 'published',
 'TTC Community Conversation | Emb Chronicles',
 'A guided online conversation for the trying-to-conceive community.')
ON DUPLICATE KEY UPDATE title = VALUES(title), excerpt = VALUES(excerpt), description = VALUES(description);

INSERT INTO testimonials
(client_name, photo_path, photo_alt, quote, sort_order, is_visible)
VALUES
('Ike & Elizabeth Okafor', NULL, NULL, 'Thank you very much for all the help you provided during the course of our treatment. It is not an easy journey, but your clarity and kindness helped us along each step of the way.', 1, 1),
('Karis & Boniface Lawal', NULL, NULL, 'Thank you for answering our questions with patience and kindness. We felt more able to understand the journey and have better conversations about our next steps.', 2, 1),
('Edward & Janis Tunde', NULL, NULL, 'The support helped us pinpoint the questions we needed to ask and gave us confidence to keep moving forward together.', 3, 1)
ON DUPLICATE KEY UPDATE client_name = VALUES(client_name);

INSERT INTO page_content
(page_key, section_key, eyebrow, heading, content, image_path, image_alt, link_label, link_url, status)
VALUES
('home', 'welcome', 'Welcome to your beginning', 'Welcome to EMB Chronicles',
 '<p>At Emb Chronicles, we do more than talk about fertility—we see the families that are coming into being. Our mission is to make the science of your fertility journey feel less like a mystery.</p><p>Through education, TTC community support, personal consultations, and live events, we walk alongside you from the first question to the final milestone. Think of us as your “Fertility Bestie”—the safe space between the clinic and the outside world.</p>',
 '/assets/images/thread-conversation.jpg', 'Two women in conversation by a window', 'More about us', '/about', 'published'),
('home', 'why', 'Why we exist', 'A clearer space between the clinic and everyday life.',
 '<p>To be your safe space for everything needed on your fertility journey.</p>', '', '', 'Contact us', '/contact', 'published'),
('about', 'intro', 'Who we are', 'Science, empathy, and a clear way forward',
 '<p>Emb Chronicles makes fertility education accessible, compassionate, and science-driven. We turn clinical complexity into language people can use, questions they can ask, and decisions they can approach with confidence.</p>', '/assets/images/thread-educator.jpg', 'An educator discussing questions during a consultation', '', '', 'published'),
('about', 'guide', 'Meet your guide', 'Zubaida’s dream-chasing philosophy',
 '<p>With a B.Sc. in Microbiology and advanced postgraduate certification in Assisted Reproductive Technology from the Institute of Medical Science Africa (IMSA), Zubaida is a clinical embryologist with nearly four years of experience working in one of Nigeria’s leading fertility clinics in Abuja.</p><p>In this role, she performs the clinical embryology and andrology procedures involved in IVF and other assisted reproductive treatments, including the handling and assessment of eggs, sperm and embryos for individuals and couples experiencing infertility.</p><p>EMB Chronicles was born from her passion for addressing infertility beyond the fertility clinic. She believes people deserve the information, language and confidence to participate more fully in decisions concerning their bodies, fertility treatment and reproductive health.</p><p>Through fertility education, consultations, community programmes and professional guidance, EMB Chronicles simplifies complex fertility information, challenges misinformation and stigma, and makes reproductive-health education, care and support more accessible. The platform also guides students and young professionals interested in clinical embryology and reproductive medicine.</p>', '', '', 'Book a conversation', '/appointment', 'published'),
('fiyff', 'mission', 'Fatima Ibrahim Yakubu Fertility Foundation', 'Making the path to parenthood more supported',
 '<p>FIYFF is the foundation arm of Emb Chronicles, dedicated to fertility awareness, advocacy, and practical financial support for eligible couples.</p>', '/assets/images/thread-outreach.jpg', 'A community outreach discussion in an outdoor courtyard', '', '', 'published'),
('community', 'vision', 'The vision', 'Your degree is not a dead end',
 '<p>“ I know how it feels to hold a life science degree and wonder it is all worth it. The path to becoming a Clinical Embryologist or STEM leader is not closed—it is waiting for the right roadmap.”</p>', '', '', '', '', 'published')
ON DUPLICATE KEY UPDATE eyebrow = VALUES(eyebrow), heading = VALUES(heading), content = VALUES(content);
