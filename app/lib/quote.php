<?php
/**
 * Quote journey: sizing rules and the draft quote for Sales (decided 18 Dec 2026).
 * Default suggestion is always Yeastar (systems, gateways) and Yealink (phones, conferencing); each line offers
 * alternatives from the other brands. Rules are a starting point for Sales to check: capacities come from the
 * manufacturer datasheets (docs/plan/raw/<brand>/).
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/products.php';

const SW_QUOTE_NEEDS = [
    'system' => 'A new phone system',
    'phones' => 'More phones or headsets for an existing system',
    'callcentre' => 'A call centre',
    'lines' => 'Connect lines (analog phones, landlines, SIM cards)',
    'meeting' => 'Meeting rooms and conferencing',
];
const SW_QUOTE_LINES = [
    'landline' => 'Landlines (copper)', 'sim' => 'Mobile SIM cards', 'internet' => 'Internet calling (SIP trunk)',
    'e1' => 'Digital E1 / PRI line', 'isdn' => 'ISDN BRI lines', 'unsure' => 'Not sure',
];
const SW_QUOTE_TIMELINE = ['asap' => 'As soon as possible', '1m' => 'Within 1 month', '3m' => 'In 1 to 3 months', 'explore' => 'Just exploring'];
const SW_QUOTE_DEPLOY = ['onsite' => 'A system in our office', 'cloud' => 'Cloud (hosted)', 'unsure' => 'Not sure, advise me'];
const SW_QUOTE_INSTALL = ['yes' => 'Yes', 'no' => 'No, we will install it', 'unsure' => 'Not sure'];
const SW_QUOTE_CURRENT = ['none' => 'No phone system', 'analog' => 'An old analog switchboard', 'ip' => 'An IP phone system', 'unsure' => 'Not sure'];

// Phone systems: maximum users (datasheets). Yeastar first = the default.
const SW_QUOTE_PBX = [
    'yeastar-p520' => 20, 'yeastar-p550' => 50, 'yeastar-p560' => 200, 'yeastar-p570' => 500,
];
const SW_QUOTE_PBX_ALT = [
    'yeastar-s20' => 20, 'yeastar-s50' => 50, 'sangoma-pbxact-25' => 25, 'sangoma-pbxact-100' => 100,
    'sangoma-e510' => 150, 'sangoma-starbox-2500' => 250, 'grandstream-ucm6300-audio' => 1500, 'grandstream-ucm6300' => 3000,
];

/** Trim text and cut it to $max characters (UTF-8 safe, without the mbstring extension). */
function sw_cut(string $text, int $max): string
{
    $text = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text) ?? '');
    return preg_match('/^.{0,' . $max . '}/us', $text, $m) ? rtrim($m[0]) : '';
}

/** Read and limit the journey answers from a request array. */
function sw_quote_answers(array $in): array
{
    $int = fn($k, $max) => max(0, min($max, (int) ($in[$k] ?? 0)));
    $pick = fn($k, array $allowed, $def) => isset($allowed[$in[$k] ?? '']) ? $in[$k] : $def;
    $needs = array_values(array_intersect(array_keys(SW_QUOTE_NEEDS), (array) ($in['needs'] ?? [])));
    $lines = array_values(array_intersect(array_keys(SW_QUOTE_LINES), (array) ($in['lines'] ?? [])));
    $a = [
        'needs' => $needs,
        'users' => $int('users', 5000),
        'sites' => max(1, $int('sites', 100)),
        'deploy' => $pick('deploy', SW_QUOTE_DEPLOY, 'unsure'),
        'install' => $pick('install', SW_QUOTE_INSTALL, 'unsure'),
        'current' => $pick('current', SW_QUOTE_CURRENT, 'unsure'),
        'lines' => $lines,
        'analog_keep' => $int('analog_keep', 500),
        'sim_count' => $int('sim_count', 64),
        'agents' => $int('agents', 2000),
        'recording' => !empty($in['recording']),
        'managers' => $int('managers', 500),
        'mobile' => $int('mobile', 500),
        'rooms' => $int('rooms', 50),
        'room_size' => ($in['room_size'] ?? '') === 'large' ? 'large' : 'small',
        'video' => !empty($in['video']),
        'existing_system' => sw_cut((string) ($in['existing_system'] ?? ''), 120),
        'timeline' => $pick('timeline', SW_QUOTE_TIMELINE, 'explore'),
    ];
    return $a;
}

function sw_quote_option(string $slug, string $tag = ''): ?array
{
    $p = sw_product($slug);
    return $p ? [
        'slug' => $slug, 'name' => $p['brand_name'] . ' ' . $p['name'], 'brand' => $p['brand'],
        'photo' => $p['photos'][0], 'summary' => $p['summary'], 'tag' => $tag,
    ] : null;
}

/** One suggestion line: the first option is the default (Yeastar/Yealink). */
function sw_quote_line(string $slot, string $label, int $qty, string $reason, array $options, string $note = ''): array
{
    $opts = [];
    foreach ($options as $slug => $tag) {
        if ($o = sw_quote_option($slug, $tag)) {
            $opts[] = $o;
        }
    }
    return ['slot' => $slot, 'label' => $label, 'qty' => max(1, $qty), 'reason' => $reason, 'note' => $note,
            'options' => $opts, 'service' => false];
}

function sw_quote_service(string $slot, string $label, int $qty, string $reason, string $note = ''): array
{
    return ['slot' => $slot, 'label' => $label, 'qty' => max(1, $qty), 'reason' => $reason, 'note' => $note,
            'options' => [], 'service' => true];
}

/** The suggested setup for these answers. */
function sw_quote_suggest(array $a): array
{
    $out = [];
    $needs = array_flip($a['needs']);
    $cc = isset($needs['callcentre']);
    $users = max($a['users'], $cc ? $a['agents'] : 0);

    // 1. Phone system
    if (isset($needs['system']) || $cc) {
        $siteNote = $a['sites'] > 1 ? "{$a['sites']} sites: Sales to check one system or one per site." : '';
        if ($a['deploy'] === 'cloud') {
            $out[] = sw_quote_service('system', 'Cloud phone system (hosted), Yeastar P-Series Cloud', max(1, $users),
                "$users users, nothing to install in the office", $siteNote);
        } else {
            $default = null;
            foreach (SW_QUOTE_PBX as $slug => $max) {
                if ($users <= $max) { $default = $slug; break; }
            }
            $note = trim(($a['deploy'] === 'unsure' ? 'Customer not sure: cloud or on-site, please advise. ' : '') . $siteNote);
            if (!$default) {
                $default = 'yeastar-p570';
                $note = trim("Over 500 users: Sales to advise. $note");
            }
            $opts = [$default => 'Recommended'];
            $alts = array_filter(SW_QUOTE_PBX_ALT, fn($max) => $max >= max(1, $users));
            asort($alts);
            $pickAlt = array_slice(array_keys($alts), 0, 3);
            if ($a['current'] === 'analog' && $users <= 50) { // modular box that keeps analog lines and phones
                array_unshift($pickAlt, $users <= 20 ? 'yeastar-s20' : 'yeastar-s50');
            }
            foreach (array_unique($pickAlt) as $s) {
                $opts[$s] ??= 'Alternative';
            }
            $cap = SW_QUOTE_PBX[$default];
            $out[] = sw_quote_line('system', 'Phone system', 1,
                "$users users" . ($cc ? " ({$a['agents']} call centre agents)" : '') . ", up to $cap supported" . ($cc ? '; call queues and reports included' : ''),
                $opts, trim($note . ($cc && $a['recording'] ? ' Call recording requested.' : '')));
        }
    }

    // 2. Desk phones, manager phones, cordless
    if (isset($needs['system']) || isset($needs['phones']) || $cc) {
        $desk = max(0, $users - $a['managers'] - $a['mobile']);
        $existing = isset($needs['phones']) && !isset($needs['system']) && !$cc
            ? 'For their existing system' . ($a['existing_system'] !== '' ? ': ' . $a['existing_system'] : '') . '. Sales to check compatibility.' : '';
        if ($desk > 0) {
            $out[] = sw_quote_line('desk', 'Desk phones', $desk, 'One per staff member' . ($a['managers'] || $a['mobile'] ? ' at a desk' : ''), [
                'yealink-t33g' => 'Recommended', 'yealink-t31p' => 'Budget', 'yealink-t43u' => 'More buttons',
                'grandstream-grp2614' => 'Alternative', 'sangoma-p325' => 'Alternative',
            ], $existing);
        }
        if ($a['managers'] > 0) {
            $out[] = sw_quote_line('manager', 'Manager phones', $a['managers'], 'Premium phone for managers', [
                'yealink-t54w' => 'Recommended', 'yealink-t57w' => 'Touch screen', 'sangoma-p370' => 'Alternative', 'grandstream-gxp2170' => 'Alternative',
            ]);
        }
        if ($a['mobile'] > 0) {
            $out[] = sw_quote_line('cordless', 'Cordless phones', $a['mobile'], 'For staff who move around', [
                'yealink-w73p' => 'Recommended', 'yealink-w79p' => 'Rugged', 'grandstream-dp750' => 'Alternative', 'grandstream-wp826' => 'Wi-Fi',
            ], 'Sales to size base stations for the building.');
        }
    }

    // 3. Headsets for agents
    if ($cc && $a['agents'] > 0) {
        $out[] = sw_quote_line('headset', 'Headsets', $a['agents'], 'One per call centre agent', [
            'sangoma-hc120' => 'Recommended', 'sangoma-h20' => 'Wireless', 'grandstream-guv3000' => 'Alternative',
        ]);
    }

    // 4. Lines and gateways
    if (isset($needs['lines']) || isset($needs['system']) || $cc) {
        $l = array_flip($a['lines']);
        if ($a['analog_keep'] > 0) {
            $n = $a['analog_keep'];
            [$slug, $qty] = $n <= 4 ? ['yeastar-ta400', 1] : ($n <= 16 ? ['yeastar-ta1600', 1] : ['yeastar-ta2400', (int) ceil($n / 24)]);
            $alts = [$slug => 'Recommended'];
            if ($n <= 2) { $alts['grandstream-ht812v2'] = 'Small'; }
            if ($n <= 48) { $alts['grandstream-gxw4200'] = 'Alternative'; }
            $out[] = sw_quote_line('analog', 'Gateway for existing analog phones', $qty, "Keeps $n analog phones or fax machines", $alts);
        }
        if (isset($l['landline'])) {
            $out[] = sw_quote_line('fxo', 'Gateway for landlines', 1, 'Keeps your current landline numbers',
                ['yeastar-ta810' => 'Recommended', 'sangoma-vega-60g' => 'Alternative']);
        }
        if (isset($l['sim'])) {
            $n = max(1, $a['sim_count'] ?: 2);
            [$slug, $qty] = $n <= 2 ? ['yeastar-tg200', 1] : ($n <= 4 ? ['yeastar-tg400', 1] : ['yeastar-tg1600', (int) ceil($n / 16)]);
            $alts = [$slug => 'Recommended'];
            foreach (['yeastar-tg200', 'yeastar-tg400', 'yeastar-tg1600'] as $s) { $alts[$s] ??= 'Other size'; }
            $out[] = sw_quote_line('sim', 'SIM gateway', $qty, "$n SIM lines; cheaper calls to mobiles and a backup route", $alts);
        }
        if (isset($l['e1'])) {
            $out[] = sw_quote_line('e1', 'Gateway for the E1 / PRI line', 1, 'Keeps the digital line and its numbers',
                ['yeastar-te200' => 'Recommended', 'sangoma-vega-100g' => 'Alternative', 'sangoma-vega-400g' => 'With failover']);
        }
        if (isset($l['isdn'])) {
            $out[] = sw_quote_line('isdn', 'Gateway for ISDN lines', 1, 'Keeps the ISDN lines and numbers',
                ['yeastar-tb400' => 'Recommended', 'sangoma-vega-60g' => 'Alternative']);
        }
        if (isset($l['internet'])) {
            $out[] = sw_quote_service('trunk', 'Internet calling lines (SIP trunk)', 1, 'Calls over the internet', 'Sales to size the number of channels.');
        }
    }

    // 5. Meeting rooms
    if (isset($needs['meeting']) && $a['rooms'] > 0) {
        $large = $a['room_size'] === 'large';
        $opts = $large
            ? ['yealink-cp965' => 'Recommended', 'grandstream-gac2570' => 'Alternative', 'yealink-cp925' => 'Smaller room']
            : ['yealink-cp925' => 'Recommended', 'grandstream-gac2570' => 'Alternative', 'yealink-cp965' => 'Larger room'];
        $out[] = sw_quote_line('meeting', 'Conference phones', $a['rooms'], ($large ? 'Large' : 'Small or medium') . ' meeting rooms', $opts);
        if ($a['video']) {
            $out[] = sw_quote_line('video', 'Video conferencing', $a['rooms'], 'Video meetings requested',
                ['grandstream-gvc3220' => 'Recommended', 'grandstream-gxv3480' => 'Desk video phone'],
                'Yealink MeetingBar (Microsoft Teams Rooms) also possible: Sales to advise.');
        }
    }

    // 6. Installation
    if ($a['install'] !== 'no' && $out) {
        $out[] = sw_quote_service('install', 'Installation, setup and training', 1,
            $a['install'] === 'yes' ? 'Requested' : 'Customer not sure: please advise');
    }
    return $out;
}

/** Products a customer can add by hand in step 3, grouped by Products-page card. */
function sw_quote_catalogue(): array
{
    $groups = [];
    foreach (SW_CARDS as $card => $label) {
        foreach (sw_products() as $p) {
            if (($p['cards'][0] ?? '') === $card) {
                $groups[$label][] = ['slug' => $p['slug'], 'name' => $p['brand_name'] . ' ' . $p['name']];
            }
        }
    }
    return $groups;
}

/**
 * The final list from what the customer sent: [{slot, slug|label, qty}], checked against real products.
 * Reasons come from the suggestion for the same answers, so Sales sees why each line is there.
 */
function sw_quote_items(array $sent, array $suggested): array
{
    $bySlot = [];
    foreach ($suggested as $s) {
        $bySlot[$s['slot']] = $s;
    }
    $items = [];
    foreach (array_slice($sent, 0, 40) as $it) {
        if (!is_array($it)) {
            continue;
        }
        $qty = max(1, min(5000, (int) ($it['qty'] ?? 1)));
        $slot = (string) ($it['slot'] ?? 'extra');
        $s = $bySlot[$slot] ?? null;
        if ($s && $s['service']) {
            $items[] = ['label' => $s['label'], 'qty' => $qty, 'reason' => $s['reason'], 'note' => $s['note'], 'changed' => false];
            continue;
        }
        $p = sw_product((string) ($it['slug'] ?? ''));
        if (!$p) {
            continue;
        }
        $changed = $s && ($s['options'][0]['slug'] ?? '') !== $p['slug'];
        $items[] = [
            'label' => $p['brand_name'] . ' ' . $p['name'] . ($s ? ' (' . $s['label'] . ')' : ''),
            'slug' => $p['slug'], 'qty' => $qty,
            'reason' => $s ? $s['reason'] : 'Added by the customer',
            'note' => trim(($changed ? 'Customer chose this instead of ' . ($s['options'][0]['name'] ?? 'the suggestion') . '. ' : '') . ($s['note'] ?? '')),
            'changed' => $changed,
        ];
    }
    return $items;
}
