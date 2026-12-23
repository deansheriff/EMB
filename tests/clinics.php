<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
restore_exception_handler();

$checks = [
    'selar_store' => valid_selar_link('https://selar.com/store/example') && valid_selar_link('https://shop.selar.co/item'),
    'reject_non_store_urls' => !valid_selar_link('http://selar.co/') && !valid_selar_link('https://selar.com.example.org/')
        && !valid_selar_link('https://selar.co@example.org/') && !valid_selar_link('javascript:alert(1)'),
];

$pdo = db();
$pdo->beginTransaction();
try {
    $tag = 'fixture-' . bin2hex(random_bytes(6));
    $month = new DateTimeImmutable('first day of this month');
    $insert = $pdo->prepare("INSERT INTO clinics
        (name, slug, description, services, city, address, phone, status, feature_month)
        VALUES (?, ?, 'Test listing', ?, 'Test city', 'Test address', '000', ?, ?)");
    foreach (['current', 'next', 'draft', 'regular'] as $kind) {
        $date = match ($kind) {
            'regular' => null,
            'next' => $month->modify('+1 month')->format('Y-m-d'),
            default => $month->format('Y-m-d'),
        };
        $insert->execute([$kind, "$tag-$kind", $tag, $kind === 'draft' ? 'draft' : 'published', $date]);
    }
    $list = published_clinics($tag);
    $checks['published_and_ordered'] = array_column($list, 'name') === ['current', 'next', 'regular'];
    $checks['monthly_rotation'] = array_column(published_clinics($tag, true), 'name') === ['current'];
    $checks['literal_search'] = published_clinics($tag . '%') === [];
} finally {
    $pdo->rollBack();
}

$passed = !in_array(false, $checks, true);
echo json_encode(compact('passed', 'checks'), JSON_PRETTY_PRINT), PHP_EOL;
exit($passed ? 0 : 1);
