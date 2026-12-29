<?php
/**
 * Saving and sending a quote request: database (table quote_requests, created on first use) and email to Sales
 * plus an acknowledgement to the customer. Settings as in booking_process.php: app/config.php, then environment,
 * then local defaults. Addresses: quote_email (default sales@skywavetech.co.zm) and quote_cc (Odoo CRM, later).
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

function sw_setting(string $key, string $env, string $default): string
{
    static $cfg = null;
    if ($cfg === null) {
        $file = __DIR__ . '/../config.php';
        $cfg = is_file($file) ? (include $file) : [];
        $cfg = is_array($cfg) ? $cfg : [];
    }
    if (isset($cfg[$key]) && $cfg[$key] !== '') {
        return (string) $cfg[$key];
    }
    $v = getenv($env);
    return ($v !== false && $v !== '') ? $v : $default;
}

function sw_db(): ?mysqli
{
    if (!class_exists('mysqli')) {
        error_log('quote: database: the mysqli extension is not installed');
        return null;
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $db = @new mysqli(sw_setting('db_host', 'DB_HOST', 'localhost'), sw_setting('db_user', 'DB_USER', 'root'),
            sw_setting('db_pass', 'DB_PASS', ''), sw_setting('db_name', 'DB_NAME', 'skywave_db'));
        $db->set_charset('utf8mb4');
        $db->query("CREATE TABLE IF NOT EXISTS quote_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reference VARCHAR(20) NOT NULL UNIQUE,
            mode VARCHAR(10) NOT NULL,
            name VARCHAR(100) NOT NULL,
            company VARCHAR(150),
            email VARCHAR(190) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            town VARCHAR(80),
            answers JSON,
            items JSON,
            message TEXT,
            source VARCHAR(190),
            ip VARCHAR(45),
            emailed TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (ip, created_at)
        ) CHARACTER SET utf8mb4");
        return $db;
    } catch (Throwable $e) {
        error_log('quote: database: ' . $e->getMessage());
        return null;
    }
}

/** Reference such as SWQ-20261218-K7F3 (no 0/O/1/I to avoid misreading). */
function sw_quote_reference(): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 4; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return 'SWQ-' . date('Ymd') . '-' . $code;
}

/** Too many requests from this address in the last hour? */
function sw_quote_too_many(?mysqli $db, string $ip): bool
{
    $_SESSION['quote_sent'] = array_filter($_SESSION['quote_sent'] ?? [], fn($t) => $t > time() - 3600);
    if (count($_SESSION['quote_sent']) >= 5) {
        return true;
    }
    if ($db) {
        try {
            $st = $db->prepare('SELECT COUNT(*) FROM quote_requests WHERE ip = ? AND created_at > NOW() - INTERVAL 1 HOUR');
            $st->bind_param('s', $ip);
            $st->execute();
            return (int) $st->get_result()->fetch_row()[0] >= 5;
        } catch (Throwable $e) {
            error_log('quote: rate check: ' . $e->getMessage());
        }
    }
    return false;
}

function sw_quote_save(?mysqli $db, array $q): bool
{
    if (!$db) {
        return false;
    }
    for ($try = 0; $try < 3; $try++) {
        try {
            $st = $db->prepare('INSERT INTO quote_requests (reference, mode, name, company, email, phone, town, answers, items, message, source, ip)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $answers = json_encode($q['answers'], JSON_UNESCAPED_UNICODE);
            $items = json_encode($q['items'], JSON_UNESCAPED_UNICODE);
            $st->bind_param('ssssssssssss', $q['reference'], $q['mode'], $q['name'], $q['company'], $q['email'], $q['phone'],
                $q['town'], $answers, $items, $q['message'], $q['source'], $q['ip']);
            $st->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // reference already used: make a new one
                $q['reference'] = sw_quote_reference();
                continue;
            }
            error_log('quote: insert: ' . $e->getMessage());
            return false;
        }
    }
    return false;
}

function sw_quote_mark_emailed(?mysqli $db, string $ref): void
{
    if ($db) {
        try {
            $st = $db->prepare('UPDATE quote_requests SET emailed = 1 WHERE reference = ?');
            $st->bind_param('s', $ref);
            $st->execute();
        } catch (Throwable $e) {
            error_log('quote: mark emailed: ' . $e->getMessage());
        }
    }
}

/** Plain-text email body for Sales: the draft quote. */
function sw_quote_sales_text(array $q): string
{
    $a = $q['answers'];
    $L = [];
    $L[] = "New quote request {$q['reference']} (" . ($q['mode'] === 'special' ? 'special request' : 'guided journey') . ')';
    $L[] = '';
    $L[] = 'CUSTOMER';
    $L[] = "Name:    {$q['name']}";
    $L[] = 'Company: ' . ($q['company'] ?: '-');
    $L[] = "Phone:   {$q['phone']}";
    $L[] = "Email:   {$q['email']}";
    $L[] = 'Town:    ' . ($q['town'] ?: '-');
    if ($q['source']) {
        $L[] = "Came from: {$q['source']}";
    }
    $L[] = '';
    if ($q['mode'] === 'special') {
        $L[] = 'WHAT THEY NEED (in their words)';
        $L[] = $q['message'];
        $L[] = '';
        $L[] = 'Staff: ' . ($a['users'] ?: 'not given') . ' | Sites: ' . ($a['sites'] ?: 'not given') . ' | Urgency: ' . ($a['urgency'] ?? '-');
    } else {
        $L[] = 'ANSWERS';
        $L[] = 'Needs:        ' . implode('; ', array_map(fn($n) => SW_QUOTE_NEEDS[$n], $a['needs']));
        $L[] = "Staff:        {$a['users']}" . ($a['managers'] ? " (managers {$a['managers']})" : '') . ($a['mobile'] ? " (on the move {$a['mobile']})" : '');
        if (in_array('callcentre', $a['needs'], true)) {
            $L[] = "Agents:       {$a['agents']}" . ($a['recording'] ? ', call recording wanted' : '');
        }
        $L[] = "Sites:        {$a['sites']}";
        $L[] = 'System:       ' . SW_QUOTE_DEPLOY[$a['deploy']] . ' | Today: ' . SW_QUOTE_CURRENT[$a['current']]
            . ($a['existing_system'] !== '' ? " ({$a['existing_system']})" : '');
        $L[] = 'Lines:        ' . ($a['lines'] ? implode(', ', array_map(fn($l) => SW_QUOTE_LINES[$l], $a['lines'])) : '-')
            . ($a['sim_count'] ? " | SIM lines: {$a['sim_count']}" : '') . ($a['analog_keep'] ? " | Analog phones to keep: {$a['analog_keep']}" : '');
        if (in_array('meeting', $a['needs'], true)) {
            $L[] = "Meeting rooms: {$a['rooms']} ({$a['room_size']})" . ($a['video'] ? ', video wanted' : '');
        }
        $L[] = 'Installation: ' . SW_QUOTE_INSTALL[$a['install']];
        $L[] = 'Timeline:     ' . SW_QUOTE_TIMELINE[$a['timeline']];
        $L[] = '';
        $L[] = 'DRAFT QUOTE (no prices; Sales to check and price)';
        if (!empty($a['skywave_choose'])) {
            $L[] = '* The customer asked Skywave to choose the products.';
        }
        foreach ($q['items'] as $i => $it) {
            $L[] = sprintf('%2d. %s  x%d', $i + 1, $it['label'], $it['qty']);
            $L[] = '    Why: ' . $it['reason'] . ($it['note'] ? ' | Note: ' . $it['note'] : '');
        }
        if ($q['message'] !== '') {
            $L[] = '';
            $L[] = 'MESSAGE FROM THE CUSTOMER';
            $L[] = $q['message'];
        }
    }
    $L[] = '';
    $L[] = 'Reply to this email to answer the customer directly.';
    return implode("\n", $L);
}

function sw_quote_customer_text(array $q): string
{
    $L = ["Hello {$q['name']},", '', "Thank you for your quote request. Your reference is {$q['reference']}.", '',
          'Our sales team will look at your request and get back to you. If anything is urgent, call +260 971 260 061 or WhatsApp +260 765 651 728 and quote your reference.', ''];
    if ($q['mode'] === 'special') {
        $L[] = 'What you told us:';
        $L[] = $q['message'];
    } elseif ($q['items']) {
        $L[] = 'What you asked about:';
        foreach ($q['items'] as $it) {
            $L[] = "- {$it['label']} x{$it['qty']}";
        }
    }
    $L[] = '';
    $L[] = 'Kind regards,';
    $L[] = 'Skywave Technologies';
    $L[] = 'https://skywavetech.co.zm';
    return implode("\n", $L);
}

function sw_mail(string $to, string $subject, string $body, string $replyTo = ''): bool
{
    $from = sw_setting('mail_from', 'SMTP_FROM', 'no-reply@skywavetech.co.zm');
    $clean = fn($s) => str_replace(["\r", "\n"], '', $s);
    $headers = [
        'From: Skywave Technologies <' . $clean($from) . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $clean($replyTo);
    }
    $subject = '=?UTF-8?B?' . base64_encode($clean($subject)) . '?=';
    return @mail($clean($to), $subject, $body, implode("\r\n", $headers));
}
