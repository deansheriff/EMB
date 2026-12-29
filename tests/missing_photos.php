<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
restore_exception_handler();

$missing = '/uploads/2020/01/' . str_repeat('0', 24) . '-960.webp';
$present = '/assets/images/thread-circle.jpg';
$hero = static fn (string $path): array => ['image_path' => $path, 'image_alt' => 'Old description'];

$data = repair_page_photos([
    'heroes' => [$hero($missing), $hero('/assets/images/hero-consultation.webp'), $hero($missing)],
    'service' => ['slug' => 'clinic-journey-advocacy', 'cover_image' => $missing, 'cover_alt' => 'Old description'],
    'events' => [
        ['slug' => 'any-event', 'cover_image' => $missing, 'cover_alt' => 'Old description'],
        ['slug' => 'other-event', 'cover_image' => $present, 'cover_alt' => 'Kept'],
    ],
    'gallery' => [['image_path' => $missing, 'alt_text' => ''], ['image_path' => $present, 'alt_text' => 'Kept']],
    'posts' => [],
    'title' => 'Page',
    'ogImage' => $missing,
    'ogImageAlt' => 'Old description',
]);
$heroPhotos = array_column($data['heroes'], 'image_path');

$checks = [
    'other_addresses_are_untouched' => available_photo('https://example.com/a.jpg') === 'https://example.com/a.jpg'
        && available_photo($present) === $present && available_photo('') === '' && available_photo(null) === '',
    'missing_upload_is_detected' => available_photo($missing) === '' && available_photo(ltrim($missing, '/')) === '',
    'hero_slides_get_different_photos' => count(array_unique($heroPhotos)) === 3 && !in_array($missing, $heroPhotos, true),
    'service_gets_its_stand_in' => $data['service']['cover_image'] === '/assets/images/thread-reflection.jpg'
        && $data['service']['cover_alt'] === 'A woman looking out of a window',
    'event_photo_is_left_out' => $data['events'][0]['cover_image'] === '' && $data['events'][0]['cover_alt'] === '',
    'working_photos_are_kept' => $data['events'][1]['cover_image'] === $present && $data['events'][1]['cover_alt'] === 'Kept',
    'gallery_drops_missing_photos' => count($data['gallery']) === 1,
    'sharing_image_falls_back' => !isset($data['ogImage']) && !isset($data['ogImageAlt']),
    'stand_in_files_exist' => !array_filter(STAND_IN_PHOTOS, static fn (array $photo): bool => !is_file(PUBLIC_PATH . '/assets/images/' . $photo[0])),
];

$failed = array_keys(array_filter($checks, static fn (bool $passed): bool => !$passed));
if ($failed) {
    throw new RuntimeException('Failed missing-photo checks: ' . implode(', ', $failed));
}

echo json_encode(['passed' => true, 'checks' => $checks], JSON_PRETTY_PRINT) . PHP_EOL;
