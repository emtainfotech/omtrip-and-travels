<?php
function searchWiki($query) {
    $url = 'https://commons.wikimedia.org/w/api.php?action=query&generator=search&gsrsearch=' . urlencode($query) . '&gsrnamespace=6&gsrlimit=10&prop=imageinfo&iiprop=url|size|mime&format=json';
    $opts = [
        'http' => [
            'header' => "User-Agent: OmTripAndTravelsBot/1.0 (info@omtripandtravels.com)\r\n",
            'timeout' => 15
        ]
    ];
    $raw = @file_get_contents($url, false, stream_context_create($opts));
    if (!$raw) return [];
    $res = json_decode($raw, true);
    if (!isset($res['query']['pages'])) return [];
    $imgs = [];
    foreach ($res['query']['pages'] as $p) {
        if (isset($p['imageinfo'][0])) {
            $info = $p['imageinfo'][0];
            if (($info['mime'] === 'image/jpeg' || $info['mime'] === 'image/png') && $info['width'] >= 1200) {
                $imgs[] = [
                    'title' => $p['title'],
                    'width' => $info['width'],
                    'height' => $info['height'],
                    'url' => $info['url']
                ];
            }
        }
    }
    return $imgs;
}

$u1 = searchWiki('Mahakaleshwar');
$u2 = searchWiki('Ujjain Ramghat OR Ujjain temple');
$u3 = searchWiki('Shipra Ujjain');
$m1 = searchWiki('Maheshwar Ahilya Fort Narmada');
$m2 = searchWiki('Mandu Jahaz Mahal');

file_put_contents(__DIR__ . '/wiki_ujjain.json', json_encode([
    'mahakaleshwar' => $u1,
    'ujjain_temple' => $u2,
    'shipra' => $u3,
    'maheshwar' => $m1,
    'mandu' => $m2
], JSON_PRETTY_PRINT));

echo "U1: " . count($u1) . ", U2: " . count($u2) . ", U3: " . count($u3) . ", M1: " . count($m1) . ", M2: " . count($m2) . "\n";
