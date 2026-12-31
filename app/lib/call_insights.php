<?php
/**
 * Call Insights sample-report enquiries (/call-insights, handover of 31 Dec 2026).
 * Each enquiry is emailed to Sales and a copy is kept in the database (table call_insights_requests,
 * created on first use). Address: call_insights_email, else quote_email, else sales@skywavetech.co.zm.
 * Uses the settings, database and mail helpers of the quote form (app/lib/quote_send.php).
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/quote.php';       // sw_cut()
require_once __DIR__ . '/quote_send.php';  // sw_setting(), sw_db(), sw_mail()

const SW_CI_USES = ['yes' => 'Yes', 'no' => 'No', 'unsure' => 'Not sure'];
const SW_CI_VOLUME = ['' => 'Not given', 'under50' => 'Under 50', '50to500' => '50 to 500', 'over500' => 'Over 500'];
const SW_CI_PACKAGES = ['' => '', 'basic' => 'Basic', 'pro' => 'Pro', 'contact-centre' => 'Contact Centre'];

/** Where enquiries go. */
function sw_ci_email(): string
{
    $to = sw_setting('call_insights_email', 'CALL_INSIGHTS_EMAIL', '');
    return $to !== '' ? $to : sw_setting('quote_email', 'QUOTE_EMAIL', 'sales@skywavetech.co.zm');
}

/** Reference such as SWC-20261231-K7F3. */
function sw_ci_reference(): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 4; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return 'SWC-' . date('Ymd') . '-' . $code;
}

/**
 * Read and check the form. Returns [enquiry, errors]; errors maps a field name to a message.
 */
function sw_ci_read(array $in): array
{
    $pick = fn($k, array $allowed, $def) => isset($allowed[$in[$k] ?? '']) ? (string) $in[$k] : $def;
    $q = [
        'name' => sw_cut((string) ($in['name'] ?? ''), 100),
        'company' => sw_cut((string) ($in['company'] ?? ''), 150),
        'email' => sw_cut((string) ($in['email'] ?? ''), 190),
        'phone' => sw_cut((string) ($in['phone'] ?? ''), 30),
        'uses_skywave' => $pick('uses_skywave', SW_CI_USES, ''),
        'calls_per_day' => $pick('calls_per_day', SW_CI_VOLUME, ''),
        'package' => $pick('package', SW_CI_PACKAGES, ''),
        'message' => sw_cut((string) ($in['message'] ?? ''), 4000),
    ];
    $errors = [];
    if ($q['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    }
    if ($q['company'] === '') {
        $errors['company'] = 'Please enter your company.';
    }
    if (!filter_var($q['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($q['phone'] !== '' && !preg_match('/^\+?[0-9 ()-]{7,30}$/', $q['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number, or leave it empty.';
    }
    if ($q['uses_skywave'] === '') {
        $errors['uses_skywave'] = 'Please tell us whether you use Skywave numbers today.';
    }
    return [$q, $errors];
}

function sw_ci_table(mysqli $db): void
{
    $db->query("CREATE TABLE IF NOT EXISTS call_insights_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reference VARCHAR(20) NOT NULL UNIQUE,
        name VARCHAR(100) NOT NULL,
        company VARCHAR(150) NOT NULL,
        email VARCHAR(190) NOT NULL,
        phone VARCHAR(30),
        uses_skywave VARCHAR(10) NOT NULL,
        calls_per_day VARCHAR(10),
        package VARCHAR(20),
        message TEXT,
        ip VARCHAR(45),
        emailed TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (ip, created_at)
    ) CHARACTER SET utf8mb4");
}

/** Too many enquiries from this visitor in the last hour? */
function sw_ci_too_many(?mysqli $db, string $ip): bool
{
    $_SESSION['ci_sent'] = array_filter($_SESSION['ci_sent'] ?? [], fn($t) => $t > time() - 3600);
    if (count($_SESSION['ci_sent']) >= 3) {
        return true;
    }
    if ($db) {
        try {
            sw_ci_table($db);
            $st = $db->prepare('SELECT COUNT(*) FROM call_insights_requests WHERE ip = ? AND created_at > NOW() - INTERVAL 1 HOUR');
            $st->bind_param('s', $ip);
            $st->execute();
            return (int) $st->get_result()->fetch_row()[0] >= 5;
        } catch (Throwable $e) {
            error_log('call insights: rate check: ' . $e->getMessage());
        }
    }
    return false;
}

function sw_ci_save(?mysqli $db, array &$q): bool
{
    if (!$db) {
        return false;
    }
    try {
        sw_ci_table($db);
    } catch (Throwable $e) {
        error_log('call insights: table: ' . $e->getMessage());
        return false;
    }
    for ($try = 0; $try < 3; $try++) {
        try {
            $st = $db->prepare('INSERT INTO call_insights_requests
                (reference, name, company, email, phone, uses_skywave, calls_per_day, package, message, ip)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $st->bind_param('ssssssssss', $q['reference'], $q['name'], $q['company'], $q['email'], $q['phone'],
                $q['uses_skywave'], $q['calls_per_day'], $q['package'], $q['message'], $q['ip']);
            $st->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // reference already used
                $q['reference'] = sw_ci_reference();
                continue;
            }
            error_log('call insights: insert: ' . $e->getMessage());
            return false;
        }
    }
    return false;
}

function sw_ci_mark_emailed(?mysqli $db, string $ref): void
{
    if ($db) {
        try {
            $st = $db->prepare('UPDATE call_insights_requests SET emailed = 1 WHERE reference = ?');
            $st->bind_param('s', $ref);
            $st->execute();
        } catch (Throwable $e) {
            error_log('call insights: mark emailed: ' . $e->getMessage());
        }
    }
}

/** Plain-text email for Sales. */
function sw_ci_sales_text(array $q): string
{
    $L = [
        "New Call Insights enquiry {$q['reference']}: free sample report",
        '',
        "Name:      {$q['name']}",
        "Company:   {$q['company']}",
        "Email:     {$q['email']}",
        'Phone:     ' . ($q['phone'] !== '' ? $q['phone'] : '-'),
        'Uses Skywave numbers today: ' . SW_CI_USES[$q['uses_skywave']],
        'Calls a day, roughly:       ' . SW_CI_VOLUME[$q['calls_per_day']],
    ];
    if ($q['package'] !== '') {
        $L[] = 'Asked about package:        ' . SW_CI_PACKAGES[$q['package']];
    }
    $L[] = '';
    $L[] = 'MESSAGE';
    $L[] = $q['message'] !== '' ? $q['message'] : '-';
    $L[] = '';
    $L[] = $q['uses_skywave'] === 'yes'
        ? 'They say they already use Skywave numbers: a sample can be prepared from their own calls.'
        : 'They do not (or are not sure they) use Skywave numbers: send the general sample report.';
    $L[] = 'The page promises a reply within two working days. Reply to this email to answer them directly.';
    return implode("\n", $L);
}

/**
 * Handle a POST: checks, save, email. Returns ['ok' => bool, 'why' => ..., 'errors' => [...], 'values' => [...]].
 */
function sw_ci_handle(array $post, string $ip): array
{
    if (!hash_equals($_SESSION['ci_token'] ?? '', (string) ($post['token'] ?? ''))) {
        return ['ok' => false, 'why' => 'expired', 'errors' => [], 'values' => []];
    }
    if (($post['website'] ?? '') !== '' || (time() - (int) ($post['started'] ?? 0)) < 4) {
        // Spam trap filled in, or sent too fast for a person: look normal, keep nothing
        return ['ok' => true, 'why' => '', 'errors' => [], 'values' => []];
    }
    [$q, $errors] = sw_ci_read($post);
    if ($errors) {
        return ['ok' => false, 'why' => 'invalid', 'errors' => $errors, 'values' => $q];
    }
    $db = sw_db();
    if (sw_ci_too_many($db, $ip)) {
        error_log("call insights: rate limit $ip");
        return ['ok' => false, 'why' => 'limit', 'errors' => [], 'values' => $q];
    }
    $q['reference'] = sw_ci_reference();
    $q['ip'] = $ip;
    $saved = sw_ci_save($db, $q);
    $subject = "Call Insights sample report {$q['reference']}: {$q['company']}";
    $emailed = sw_mail(sw_ci_email(), $subject, sw_ci_sales_text($q), $q['email']);
    if ($emailed) {
        sw_ci_mark_emailed($db, $q['reference']);
    }
    if (!$saved && !$emailed) {
        error_log("call insights: not saved and not emailed: {$q['reference']}");
        return ['ok' => false, 'why' => 'send', 'errors' => [], 'values' => $q];
    }
    $_SESSION['ci_sent'][] = time();
    return ['ok' => true, 'why' => '', 'errors' => [], 'values' => []];
}
