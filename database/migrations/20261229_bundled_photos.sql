-- Replace starter stock photos with the photos bundled in the site.
-- Each change matches the original stock address, so photos chosen in the admin stay as they are.
START TRANSACTION;

UPDATE hero_slides SET image_path='/assets/images/thread-educator.jpg', image_alt='A fertility educator going through notes with a client'
WHERE image_path LIKE 'https://images.unsplash.com/photo-1538108149393-fbbd81895907%';

UPDATE services SET cover_image='/assets/images/thread-educator.jpg', cover_alt='A fertility educator going through notes with a client'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1576091160550-2173dba999ef%';
UPDATE services SET cover_image='/assets/images/thread-graduates.jpg', cover_alt='Two scientists working at a microscope in a laboratory'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1579684385127-1ef15d508118%';
UPDATE services SET cover_image='/assets/images/thread-conversation.jpg', cover_alt='Two women talking through options on a sofa'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1576765608866-5b51046452be%';
UPDATE services SET cover_image='/assets/images/thread-reflection.jpg', cover_alt='A woman looking out of a window'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1584982751601-97dcc096659c%';
UPDATE services SET cover_image='/assets/images/thread-circle.jpg', cover_alt='Women talking together in a sunlit living room'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85%';

UPDATE events SET cover_image='/assets/images/thread-outreach.jpg', cover_alt='A community outreach discussion in an outdoor courtyard'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1521791136064-7986c2920216%';
UPDATE events SET cover_image='/assets/images/thread-circle.jpg', cover_alt='Women talking together in a sunlit living room'
WHERE cover_image LIKE 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac%';

-- A stranger's photo beside Zubaida's biography would be misleading. Upload a real one in Page content.
UPDATE page_content SET image_path='', image_alt=''
WHERE page_key='about' AND section_key='guide' AND image_path LIKE 'https://images.unsplash.com/photo-1551836022-d5d88e9218df%';

-- About and Services opened with the same photo.
UPDATE page_content SET image_path='/assets/images/hero-consultation.webp', image_alt='A couple talking with a fertility educator at a round table'
WHERE page_key='services' AND section_key='intro' AND image_path='/assets/images/thread-educator.jpg';

UPDATE page_content SET eyebrow='For people trying to conceive (TTC)'
WHERE page_key='community' AND section_key='ttc' AND eyebrow='For the TTC community';

-- Stock couples were stored against named clients. The website never shows these.
UPDATE testimonials SET photo_path=NULL, photo_alt=NULL
WHERE photo_path LIKE 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac%'
   OR photo_path LIKE 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2%'
   OR photo_path LIKE 'https://images.unsplash.com/photo-1501901609772-df0848060b33%';

INSERT IGNORE INTO site_settings (`key`, `value`, `type`) VALUES ('bundled_photos_installed', '1', 'text');
COMMIT;
