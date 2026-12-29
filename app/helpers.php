<?php
declare(strict_types=1);

function load_env(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
}

function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);
    return $value === false || $value === null || $value === '' ? $default : $value;
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env('DB_HOST', '127.0.0.1'),
        env('DB_PORT', '3306'),
        env('DB_DATABASE', 'emb_chronicles')
    );
    $pdo = new PDO($dsn, (string) env('DB_USERNAME', 'root'), (string) env('DB_PASSWORD', ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim((string) env('APP_URL', ''), '/');
    return $base . '/' . ltrim($path, '/');
}

/** Resolve managed calls to action without prefixing external links or fragments. */
function editorial_link(?string $path): string
{
    $path = trim((string) $path);
    if (str_starts_with($path, '#') || preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url($path);
}

function asset(string $path): string
{
    $relative = 'assets/' . ltrim($path, '/');
    $absolute = PUBLIC_PATH . '/' . $relative;
    $version = is_file($absolute) ? '?v=' . filemtime($absolute) : '';
    return url($relative) . $version;
}

function site_icon(string $name): string
{
    $path = match ($name) {
        'arrow' => 'M4 12h16m-7-7 7 7-7 7',
        'back' => 'M20 12H4m7-7-7 7 7 7',
        'check' => 'm5 12 5 5L20 6',
        'menu' => 'M4 7h16M4 12h16M4 17h16',
        'close' => 'm6 6 12 12M18 6 6 18',
        'pin' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'phone' => 'm4 3 4-1 2 6-2.5 2c1.5 3 3.5 5 6.5 6.5l2-2.5 6 2-1 4c-.3 1-1.5 2-3 1.7C10 20 4 14 2.3 6 2 4.5 3 3.3 4 3Z',
        'mail' => 'M4 4.5h16q2 0 2 2v11q0 2-2 2H4q-2 0-2-2v-11q0-2 2-2ZM3 6l9 7 9-7',
        'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM12 6v6l4 2',
        'calendar' => 'M5 5h14q2 0 2 2v12q0 2-2 2H5q-2 0-2-2V7q0-2 2-2ZM7 3v4m10-4v4M3 10h18m-13 5 3 3 5-5',
        'clinic' => 'M2 21h20M5 21V4q0-2 2-2h10q2 0 2 2v17M9 21v-6h6v6M9 8h6m-3-3v6',
        'people' => 'M14 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM2 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2M17 3a4 4 0 0 1 0 8m1 3a6 6 0 0 1 4 6v1',
        'heart' => 'M12 21 3.5 12C-2 5 7-1 12 6c5-7 14-1 8.5 6ZM9 12h6m-3-3v6',
        'chat' => 'M20 15a8 8 0 0 1-8 4H8l-6 3 1.7-6A9.5 8.5 0 1 1 20 15ZM8 9h8m-8 4h5',
    };
    return '<svg class="site-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="' . $path . '"/></svg>';
}

/** Only advertise variants present on disk. Keep the original for smaller uploads. */
function image_sources(string $path, string $sizes = '(max-width: 900px) 95vw, 650px'): string
{
    if (preg_match('#^(/assets/images/[\w-]+)\.(?:jpg|webp)$#', $path, $match)) {
        $sources = [];
        foreach ([480, 960, 1400] as $width) {
            $file = $match[1] . '-' . $width . '.webp';
            if (is_file(PUBLIC_PATH . $file)) {
                $sources[] = media_url($file) . ' ' . $width . 'w';
            }
        }
        if ($sources && count($sources) < 3 && ($dimensions = getimagesize(PUBLIC_PATH . $path))) {
            $sources[] = media_url($path) . ' ' . $dimensions[0] . 'w';
        }
        return $sources ? 'srcset="' . e(implode(', ', $sources)) . '" sizes="' . e($sizes) . '"' : '';
    }
    $original = MediaUploader::preferOriginal($path);
    if (!preg_match('#^(/uploads/\d{4}/\d{2}/[a-f0-9]{24})-original\.(jpg|png|webp)$#i', $original, $match)) {
        return '';
    }
    $sources = [];
    foreach ([480, 960, 1440] as $width) {
        $file = $match[1] . '-' . $width . '.webp';
        if (is_file(PUBLIC_PATH . $file)) {
            $sources[] = media_url($file) . ' ' . $width . 'w';
        }
    }
    if (count($sources) < 3 && is_file(PUBLIC_PATH . $original)) {
        $dimensions = getimagesize(PUBLIC_PATH . $original);
        if ($dimensions) {
            $sources[] = media_url($original) . ' ' . $dimensions[0] . 'w';
        }
    }
    return $sources ? 'srcset="' . e(implode(', ', $sources)) . '" sizes="' . e($sizes) . '"' : '';
}

function media_url(?string $path): string
{
    if (!$path) {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url(ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

/** Bundled photos that stand in when an uploaded file is no longer on the server. */
const STAND_IN_PHOTOS = [
    'home:welcome' => ['thread-conversation.jpg', 'Two women in conversation by a window'],
    'about:intro' => ['thread-educator.jpg', 'An educator discussing questions during a consultation'],
    'services:intro' => ['hero-consultation.webp', 'A couple talking with a fertility educator at a round table'],
    'fiyff:mission' => ['thread-outreach.jpg', 'A community outreach discussion in an outdoor courtyard'],
    'community:ttc' => ['thread-circle.jpg', 'Women talking in a sunlit community gathering space'],
    'community:stem' => ['thread-graduates.jpg', 'Two science graduates working together in a laboratory'],
    'consultations-and-ivf-overview' => ['thread-educator.jpg', 'A fertility educator going through notes with a client'],
    'fertility-education-and-ivf-clarity' => ['thread-graduates.jpg', 'Two scientists working at a microscope in a laboratory'],
    'strategic-clinic-guidance' => ['thread-conversation.jpg', 'Two women talking through options on a sofa'],
    'clinic-journey-advocacy' => ['thread-reflection.jpg', 'A woman looking out of a window'],
    'the-safe-space-consultation' => ['thread-circle.jpg', 'Women talking together in a sunlit living room'],
];

/** Returns a usable photo path, or '' when an uploaded file is no longer on the server. */
function available_photo(?string $path): string
{
    $path = trim((string) $path);
    $local = '/' . ltrim($path, '/');
    if (!str_starts_with($local, '/uploads/') || is_file(PUBLIC_PATH . $local)) {
        return $path;
    }
    $original = MediaUploader::preferOriginal($local);
    return is_file(PUBLIC_PATH . $original) ? $original : '';
}

/**
 * Replaces a missing upload in one database row. Without a stand-in the photo is
 * left out, because an unrelated picture on an event, article, or clinic would mislead.
 */
function repair_row_photo(array $row, ?array $standIn = null): array
{
    foreach (['cover_image' => 'cover_alt', 'image_path' => 'image_alt'] as $column => $altColumn) {
        if (empty($row[$column])) {
            continue;
        }
        $photo = available_photo($row[$column]);
        if ($photo === '') {
            $row[$altColumn] = $standIn[1] ?? '';
            $photo = $standIn ? '/assets/images/' . $standIn[0] : '';
        }
        $row[$column] = $photo;
    }
    return $row;
}

/** Hero slides always need a photo; avoid repeating one that another slide shows. */
function repair_hero_photos(array $heroes): array
{
    $used = array_filter(array_map(static fn (array $hero): string => available_photo($hero['image_path']), $heroes));
    foreach ($heroes as $index => $hero) {
        $standIn = null;
        foreach (['services:intro', 'about:intro', 'community:stem', 'community:ttc'] as $key) {
            if (!in_array('/assets/images/' . STAND_IN_PHOTOS[$key][0], $used, true)) {
                $standIn = STAND_IN_PHOTOS[$key];
                break;
            }
        }
        $heroes[$index] = repair_row_photo($hero, $standIn ?? STAND_IN_PHOTOS['services:intro']);
        $used[] = $heroes[$index]['image_path'];
    }
    return $heroes;
}

/** Keeps public pages free of broken images. Saved records are never changed. */
function repair_page_photos(array $data): array
{
    foreach ($data as $key => $value) {
        if ($key === 'heroes') {
            $data[$key] = repair_hero_photos($value);
        } elseif ($key === 'gallery') {
            $data[$key] = array_values(array_filter($value, static fn (array $item): bool => available_photo($item['image_path']) !== ''));
        } elseif (is_array($value)) {
            $isRow = isset($value['cover_image']) || isset($value['image_path']);
            $data[$key] = $isRow
                ? repair_row_photo($value, STAND_IN_PHOTOS[$value['slug'] ?? ''] ?? null)
                : array_map(static fn (mixed $row): mixed => is_array($row) ? repair_row_photo($row, STAND_IN_PHOTOS[$row['slug'] ?? ''] ?? null) : $row, $value);
        }
    }
    if (!empty($data['ogImage']) && available_photo($data['ogImage']) === '') {
        // Shared links fall back to the default sharing image.
        unset($data['ogImage'], $data['ogImageAlt']);
    }
    return $data;
}

function render(string $view, array $data = [], string $layout = 'public'): void
{
    if ($layout === 'public') {
        $data = repair_page_photos($data);
    }
    extract($data, EXTR_SKIP);
    $viewFile = BASE_PATH . '/views/' . $view . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $view);
    }
    ob_start();
    require $viewFile;
    $content = (string) ob_get_clean();
    require BASE_PATH . '/views/layouts/' . $layout . '.php';
}

function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return '/' . trim($path, '/');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = (string) ($_POST['_csrf'] ?? '');
    if ($token === '' || !hash_equals((string) ($_SESSION['_csrf'] ?? ''), $token)) {
        http_response_code(419);
        render('errors/419', ['title' => 'Session expired']);
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = compact('type', 'message');
}

function pull_flashes(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function store_old(array $data): void
{
    unset($data['_csrf'], $data['website']);
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old'], $_SESSION['_errors']);
}

/** Returns to a form with a message for each field, keyed by field name. */
function reject_form(array $errors, string $path): never
{
    $_SESSION['_errors'] = $errors;
    flash('error', count($errors) === 1
        ? (string) reset($errors)
        : 'Please check the ' . count($errors) . ' highlighted answers.');
    redirect($path);
}

/** Attributes that link a control to its error and help text. */
function field_attrs(string $name, string $id, string $helpId = ''): string
{
    $hasError = isset($_SESSION['_errors'][$name]);
    $describedBy = trim(($hasError ? $id . '-error ' : '') . $helpId);
    return ($hasError ? ' aria-invalid="true"' : '')
        . ($describedBy !== '' ? ' aria-describedby="' . e($describedBy) . '"' : '');
}

function field_error(string $name, string $id): string
{
    $message = $_SESSION['_errors'][$name] ?? null;
    return $message === null ? '' : '<p class="field-error" id="' . e($id) . '-error">' . e($message) . '</p>';
}

/** Identifies a submission so an accidental second tap can be recognised. */
function form_fingerprint(): string
{
    $data = $_POST;
    unset($data['_csrf']);
    $files = array_map(static fn (array $file): array => [$file['name'] ?? '', $file['size'] ?? 0], $_FILES);
    return hash('sha256', serialize([$data, $files]));
}

/** Sends a repeat of an already accepted submission to the original result. */
function replay_accepted_form(string $form): void
{
    $accepted = $_SESSION['_accepted'][$form] ?? null;
    if (!$accepted || !hash_equals($accepted['fingerprint'], form_fingerprint())) {
        return;
    }
    $age = time() - $accepted['at'];
    if ($age < 600) {
        redirect($age < 60 ? $accepted['url'] : $accepted['later_url']);
    }
}

/** Records an accepted submission, then redirects to its result. */
function accept_form(string $form, string $person, string $url, ?string $laterUrl = null): never
{
    form_throttle_record($form, $person);
    $_SESSION['_accepted'][$form] = [
        'fingerprint' => form_fingerprint(),
        'at' => time(),
        'url' => $url,
        'later_url' => $laterUrl ?? $url,
    ];
    redirect($url);
}

function slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($value)) ?: '';
    return trim($value, '-') ?: bin2hex(random_bytes(4));
}

function setting(string $key, mixed $default = ''): mixed
{
    static $settings;
    if ($settings === null) {
        try {
            $settings = db()->query('SELECT `key`, `value` FROM site_settings')
                ->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (Throwable) {
            $settings = [];
        }
        if ($settings) {
            try {
                $settings = apply_env_setting_defaults($settings);
            } catch (Throwable) {
                // Keep the saved settings if the one-time defaults cannot be written.
            }
        }
    }
    return $settings[$key] ?? $default;
}

/**
 * Copies SMTP and Paystack credentials from the environment into site settings
 * the first time they are found and the matching settings are still empty.
 * A sentinel row makes this a one-time default, so later admin changes win.
 */
function apply_env_setting_defaults(array $settings): array
{
    $groups = [
        'smtp' => [
            'trigger' => 'SMTP_HOST',
            'empty_setting' => 'smtp_host',
            'map' => [
                'smtp_host' => ['SMTP_HOST', 'text'],
                'smtp_port' => ['SMTP_PORT', 'number'],
                'smtp_encryption' => ['SMTP_ENCRYPTION', 'text'],
                'smtp_username' => ['SMTP_USERNAME', 'text'],
                'smtp_password' => ['SMTP_PASSWORD', 'secret'],
                'smtp_from_email' => ['SMTP_FROM_EMAIL', 'email'],
                'smtp_from_name' => ['SMTP_FROM_NAME', 'text'],
                'smtp_admin_email' => ['SMTP_ADMIN_EMAIL', 'email'],
            ],
            'flag' => ['smtp_enabled', 'SMTP_ENABLED'],
        ],
        'paystack' => [
            'trigger' => 'PAYSTACK_SECRET_KEY',
            'empty_setting' => 'paystack_secret_key',
            'map' => [
                'paystack_public_key' => ['PAYSTACK_PUBLIC_KEY', 'text'],
                'paystack_secret_key' => ['PAYSTACK_SECRET_KEY', 'secret'],
            ],
            'flag' => ['paystack_enabled', 'PAYSTACK_ENABLED'],
        ],
    ];
    foreach ($groups as $name => $group) {
        $sentinel = 'env_defaults_' . $name . '_applied';
        if (isset($settings[$sentinel]) || trim((string) env($group['trigger'], '')) === '') {
            continue;
        }
        $updates = [];
        if (trim((string) ($settings[$group['empty_setting']] ?? '')) === '') {
            foreach ($group['map'] as $settingKey => [$envKey, $type]) {
                $value = trim((string) env($envKey, ''));
                if ($value !== '') {
                    $updates[$settingKey] = [$value, $type];
                }
            }
            [$flagKey, $flagEnv] = $group['flag'];
            if (filter_var(env($flagEnv, 'false'), FILTER_VALIDATE_BOOLEAN)) {
                $updates[$flagKey] = ['1', 'boolean'];
            }
        }
        $updates[$sentinel] = ['1', 'boolean'];
        $stmt = db()->prepare(
            'INSERT INTO site_settings (`key`, `value`, `type`) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `type` = VALUES(`type`)'
        );
        foreach ($updates as $settingKey => [$value, $type]) {
            $stmt->execute([$settingKey, $value, $type]);
            $settings[$settingKey] = $value;
        }
    }
    return $settings;
}

/** Editable brand colours: key => [label, help text, default hex]. Keys match the Tailwind palette. */
const THEME_COLORS = [
    'wine' => ['Primary', 'Headings, footer background, and button hover.', '#39291F'],
    'berry' => ['Accent', 'Text links, icons, and small highlights.', '#C4490B'],
    'blush' => ['Soft accent', 'Light tinted panels.', '#FFF3E8'],
    'sage' => ['Secondary', 'Success messages and secondary highlights.', '#486654'],
    'amber' => ['Highlight', 'Main buttons, the foundation panel, and the active menu underline.', '#F67B29'],
    'ivory' => ['Page background', 'Background behind most page sections.', '#FFFFFF'],
    'ink' => ['Body text', 'Main paragraph and heading text.', '#27221E'],
    'muted' => ['Muted text', 'Supporting text, captions, and labels.', '#665F59'],
    'line' => ['Borders', 'Card borders and dividers.', '#EAE3DC'],
];

function normalize_hex_color(string $value): ?string
{
    $value = trim($value);
    if (preg_match('/^#?([0-9a-f]{3})$/i', $value, $m)) {
        $value = '#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2];
    }
    if (!preg_match('/^#?([0-9a-f]{6})$/i', $value, $m)) {
        return null;
    }
    return '#' . strtoupper($m[1]);
}

/** @return array<string, string> theme key => #RRGGBB, saved values falling back to defaults */
function theme_colors(): array
{
    $colors = [];
    foreach (THEME_COLORS as $key => [, , $default]) {
        $colors[$key] = normalize_hex_color((string) setting('theme_color_' . $key, '')) ?? $default;
    }
    return $colors;
}

/** Inline CSS that overrides the default palette, or '' when nothing differs from the defaults. */
function theme_css_variables(): string
{
    $declarations = [];
    foreach (theme_colors() as $key => $hex) {
        if ($hex === THEME_COLORS[$key][2]) {
            continue;
        }
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        $declarations[] = '--color-' . $key . ':' . $r . ' ' . $g . ' ' . $b;
    }
    return $declarations ? ':root{' . implode(';', $declarations) . '}' : '';
}

function client_ip(): string
{
    if (filter_var(env('TRUST_PROXY', 'false'), FILTER_VALIDATE_BOOLEAN)) {
        $forwarded = trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0]);
        if (filter_var($forwarded, FILTER_VALIDATE_IP)) {
            return $forwarded;
        }
    }
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function rate_limit_count(string $bucket, string $key, int $windowSeconds): int
{
    try {
        return (int) query_value(
            'SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND key_hash = ? AND created_at > (NOW() - INTERVAL ' . max(1, $windowSeconds) . ' SECOND)',
            [$bucket, hash('sha256', strtolower($key))]
        );
    } catch (Throwable) {
        // Fail open if the rate_limits table has not been migrated yet.
        return 0;
    }
}

function rate_limit_record(string $bucket, string $key): void
{
    try {
        db()->prepare('INSERT INTO rate_limits (bucket, key_hash) VALUES (?, ?)')
            ->execute([$bucket, hash('sha256', strtolower($key))]);
        if (random_int(1, 50) === 1) {
            db()->exec('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 2 DAY)');
        }
    } catch (Throwable) {
    }
}

function rate_limit_clear(string $bucket, string $key): void
{
    try {
        db()->prepare('DELETE FROM rate_limits WHERE bucket = ? AND key_hash = ?')
            ->execute([$bucket, hash('sha256', strtolower($key))]);
    } catch (Throwable) {
    }
}

/**
 * Limits accepted submissions only, so correcting a mistake never counts.
 * The per-person cap stops repeats; the address cap is much higher because
 * mobile networks put many visitors behind one IP address.
 */
function form_throttled(string $form, string $person, int $cooldownSeconds = 20, int $maxPerPerson = 5, int $maxPerAddress = 60): bool
{
    $last = (int) ($_SESSION['_rate'][$form] ?? 0);
    return ($last > 0 && time() - $last < $cooldownSeconds)
        || rate_limit_count('form:' . $form . ':person', $person, 3600) >= $maxPerPerson
        || rate_limit_count('form:' . $form, client_ip(), 3600) >= $maxPerAddress;
}

function form_throttle_record(string $form, string $person): void
{
    $_SESSION['_rate'][$form] = time();
    rate_limit_record('form:' . $form . ':person', $person);
    rate_limit_record('form:' . $form, client_ip());
}

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function safe_back_url(string $fallback = '/'): string
{
    $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    $appHost = parse_url((string) env('APP_URL', ''), PHP_URL_HOST);
    $refererHost = parse_url($referer, PHP_URL_HOST);
    $currentHost = $_SERVER['HTTP_HOST'] ?? null;
    if ($referer !== '' && $refererHost && ($refererHost === $appHost || $refererHost === $currentHost)) {
        return $referer;
    }
    return url($fallback);
}

/**
 * Allow-list HTML sanitizer for admin-authored rich text (blog posts, event
 * and service descriptions, page sections). Scripts, embeds, forms, inline
 * styles, event handlers, and unsafe URL schemes are removed.
 */
function safe_html(?string $html): string
{
    $html = (string) $html;
    if (trim($html) === '') {
        return '';
    }
    static $cache = [];
    $cacheKey = md5($html);
    if (isset($cache[$cacheKey])) {
        return $cache[$cacheKey];
    }

    $document = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML(
        '<?xml encoding="UTF-8"><div data-safe-root="1">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = (new DOMXPath($document))->query('//div[@data-safe-root="1"]')->item(0);
    if (!$root instanceof DOMElement) {
        return $cache[$cacheKey] = e(strip_tags($html));
    }
    safe_html_clean_children($root);
    $output = '';
    foreach (iterator_to_array($root->childNodes) as $child) {
        $output .= $document->saveHTML($child);
    }
    return $cache[$cacheKey] = $output;
}

function safe_html_clean_children(DOMNode $parent): void
{
    static $allowed = [
        'p' => [], 'br' => [], 'hr' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'small' => [], 'sub' => [], 'sup' => [], 'span' => [], 'div' => [], 'blockquote' => ['cite'],
        'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'ul' => [], 'ol' => ['start', 'type'], 'li' => [], 'dl' => [], 'dt' => [], 'dd' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'figure' => [], 'figcaption' => [], 'code' => [], 'pre' => [], 'mark' => [], 'abbr' => ['title'],
        'table' => [], 'thead' => [], 'tbody' => [], 'tfoot' => [], 'tr' => [], 'caption' => [],
        'th' => ['colspan', 'rowspan', 'scope'], 'td' => ['colspan', 'rowspan'],
    ];
    static $dropWithContent = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input',
        'button', 'select', 'textarea', 'option', 'meta', 'link', 'base', 'svg', 'math', 'template',
        'noscript', 'audio', 'video', 'source', 'track', 'canvas', 'title', 'head',
    ];

    foreach (iterator_to_array($parent->childNodes) as $node) {
        if ($node instanceof DOMText) {
            continue;
        }
        if (!$node instanceof DOMElement) {
            $parent->removeChild($node);
            continue;
        }
        $tag = strtolower($node->tagName);
        if (in_array($tag, $dropWithContent, true)) {
            $parent->removeChild($node);
            continue;
        }
        if (!isset($allowed[$tag])) {
            safe_html_clean_children($node);
            while ($node->firstChild) {
                $parent->insertBefore($node->firstChild, $node);
            }
            $parent->removeChild($node);
            continue;
        }
        $permitted = array_merge($allowed[$tag], ['class']);
        foreach (iterator_to_array($node->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            if (!in_array($name, $permitted, true)) {
                $node->removeAttribute($attribute->name);
                continue;
            }
            if (in_array($name, ['href', 'src', 'cite'], true)
                && !safe_html_url_allowed($attribute->value, $name === 'href' ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https'])) {
                $node->removeAttribute($attribute->name);
            }
        }
        if ($tag === 'a' && strtolower($node->getAttribute('target')) === '_blank') {
            $node->setAttribute('rel', 'noopener noreferrer');
        }
        safe_html_clean_children($node);
    }
}

function safe_html_url_allowed(string $url, array $schemes): bool
{
    $normalized = preg_replace('/[\x00-\x20]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '';
    if (!preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalized, $matches)) {
        return true;
    }
    return in_array(strtolower($matches[1]), $schemes, true);
}

function page_section(string $page, string $section): ?array
{
    static $cache = [];
    $key = $page . ':' . $section;
    if (!array_key_exists($key, $cache)) {
        $stmt = db()->prepare("SELECT * FROM page_content WHERE page_key = ? AND section_key = ? AND status = 'published' LIMIT 1");
        $stmt->execute([$page, $section]);
        $row = $stmt->fetch();
        $cache[$key] = $row ? repair_row_photo($row, STAND_IN_PHOTOS[$key] ?? null) : null;
    }
    return $cache[$key];
}

function page_content(string $page, string $section, string $default = ''): string
{
    $managedSection = page_section($page, $section);
    return $managedSection ? (string) $managedSection['content'] : $default;
}

function auth_user(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    static $user;
    if ($user === null) {
        $stmt = db()->prepare(
            "SELECT a.id, a.name, a.email, a.role, a.is_active, a.last_login_at,
                    GROUP_CONCAT(DISTINCT r.name ORDER BY r.name SEPARATOR ', ') AS role_names
             FROM admins a
             LEFT JOIN admin_roles ar ON ar.admin_id = a.id
             LEFT JOIN roles r ON r.id = ar.role_id
             WHERE a.id = ? AND a.is_active = 1
             GROUP BY a.id LIMIT 1"
        );
        $stmt->execute([(int) $_SESSION['admin_id']]);
        $user = $stmt->fetch() ?: null;
        if ($user) {
            $user['role'] = $user['role_names'] ?: 'No assigned role';
        } else {
            unset($_SESSION['admin_id']);
        }
    }
    return $user;
}

function require_auth(): void
{
    if (!auth_user()) {
        $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? '/admin';
        redirect('/admin/login');
    }
}

function auth_roles(): array
{
    static $roles;
    if ($roles === null) {
        $user = auth_user();
        $roles = $user
            ? query_all(
                'SELECT r.id, r.name, r.slug, r.is_super
                 FROM roles r JOIN admin_roles ar ON ar.role_id = r.id
                 WHERE ar.admin_id = ? ORDER BY r.name',
                [$user['id']]
            )
            : [];
    }
    return $roles;
}

function is_super_admin(): bool
{
    foreach (auth_roles() as $role) {
        if ((int) $role['is_super'] === 1) {
            return true;
        }
    }
    return false;
}

function auth_permissions(): array
{
    static $permissions;
    if ($permissions === null) {
        $user = auth_user();
        if (!$user) {
            $permissions = [];
        } elseif (is_super_admin()) {
            $permissions = query_all('SELECT slug FROM permissions ORDER BY slug');
            $permissions = array_column($permissions, 'slug');
        } else {
            $permissions = query_all(
                'SELECT DISTINCT p.slug
                 FROM permissions p
                 JOIN role_permissions rp ON rp.permission_id = p.id
                 JOIN admin_roles ar ON ar.role_id = rp.role_id
                 WHERE ar.admin_id = ? ORDER BY p.slug',
                [$user['id']]
            );
            $permissions = array_column($permissions, 'slug');
        }
    }
    return $permissions;
}

function can(string $permission): bool
{
    return auth_user() !== null
        && (is_super_admin() || in_array($permission, auth_permissions(), true));
}

function can_any(array $permissions): bool
{
    foreach ($permissions as $permission) {
        if (can($permission)) {
            return true;
        }
    }
    return false;
}

function require_permission(string $permission): void
{
    if (can($permission)) {
        return;
    }
    http_response_code(403);
    render('errors/403', [
        'title' => 'Access denied',
        'requiredPermission' => $permission,
    ], 'admin');
    exit;
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare(
        'SELECT a.* FROM admins a
         WHERE a.email = ? AND a.is_active = 1
           AND EXISTS (SELECT 1 FROM admin_roles ar WHERE ar.admin_id = a.id)
         LIMIT 1'
    );
    $stmt->execute([strtolower(trim($email))]);
    $admin = $stmt->fetch();
    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        return false;
    }
    session_regenerate_id(true);
    rate_limit_clear('login_email', strtolower(trim($email)));
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$admin['id']]);
    return true;
}

const DEFAULT_ADMIN_PASSWORD = 'ChangeMe123!';
const LOGIN_MAX_FAILURES_PER_EMAIL = 5;
const LOGIN_MAX_FAILURES_PER_IP = 20;
const LOGIN_FAILURE_WINDOW_SECONDS = 900;

function login_locked_out(string $email): bool
{
    $email = strtolower(trim($email));
    return rate_limit_count('login_email', $email, LOGIN_FAILURE_WINDOW_SECONDS) >= LOGIN_MAX_FAILURES_PER_EMAIL
        || rate_limit_count('login_ip', client_ip(), LOGIN_FAILURE_WINDOW_SECONDS) >= LOGIN_MAX_FAILURES_PER_IP;
}

function record_login_failure(string $email): void
{
    rate_limit_record('login_email', strtolower(trim($email)));
    rate_limit_record('login_ip', client_ip());
}

function logout_admin(): void
{
    unset($_SESSION['admin_id']);
    session_regenerate_id(true);
}

function query_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function query_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch() ?: null;
}

function query_value(string $sql, array $params = []): mixed
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function form_rate_limited(string $key, int $seconds = 20): bool
{
    $last = (int) ($_SESSION['_rate'][$key] ?? 0);
    if ($last > 0 && time() - $last < $seconds) {
        return true;
    }
    $_SESSION['_rate'][$key] = time();
    return false;
}

function is_honeypot_clean(): bool
{
    return trim((string) ($_POST['website'] ?? '')) === '';
}

function format_date(?string $date, string $format = 'M j, Y'): string
{
    if (!$date) {
        return 'Date to be announced';
    }
    return (new DateTimeImmutable($date))->format($format);
}

function money_to_subunit(string $amount): int
{
    $normalized = str_replace([',', ' '], '', trim($amount));
    if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $normalized)) {
        return 0;
    }
    [$whole, $decimal] = array_pad(explode('.', $normalized, 2), 2, '');
    return ((int) $whole * 100) + (int) str_pad($decimal, 2, '0');
}

function format_money(int $subunit, string $currency = 'NGN'): string
{
    $symbol = strtoupper($currency) === 'NGN' ? '₦' : strtoupper($currency) . ' ';
    return $symbol . number_format($subunit / 100, $subunit % 100 === 0 ? 0 : 2);
}

function new_booking_code(): string
{
    return 'EMB-' . strtoupper(bin2hex(random_bytes(10)));
}

function excerpt(string $html, int $length = 150): string
{
    $text = trim(strip_tags($html));
    return mb_strlen($text) <= $length ? $text : mb_substr($text, 0, $length - 1) . '…';
}

/**
 * Whether uploaded files sit on a mounted volume that survives a container
 * redeploy. Returns null outside a Linux container, where this cannot be told.
 */
function uploads_storage_is_persistent(): ?bool
{
    if (!is_file('/.dockerenv') || !is_readable('/proc/mounts')) {
        return null;
    }
    $mountPoints = [];
    foreach ((array) @file('/proc/mounts', FILE_IGNORE_NEW_LINES) as $line) {
        $fields = explode(' ', (string) $line);
        if (isset($fields[1])) {
            $mountPoints[] = str_replace('\040', ' ', $fields[1]);
        }
    }
    $root = realpath(BASE_PATH) ?: BASE_PATH;
    return in_array($root . '/storage', $mountPoints, true)
        || in_array($root . '/public/uploads', $mountPoints, true);
}
