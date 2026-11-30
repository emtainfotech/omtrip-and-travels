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
            if (($info['mime'] === 'image/jpeg' || $info['mime'] === 'image/png') && $info['width'] >= 1400 && $info['width'] > $info['height']) {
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

$results = [
    'ujjain' => searchWiki('Mahakaleshwar Temple Ujjain landscape'),
    'omkareshwar' => searchWiki('Omkareshwar temple Narmada river'),
    'bhopal' => searchWiki('Bhojtal Bhopal Upper Lake'),
    'sanchi' => searchWiki('Great Stupa at Sanchi'),
    'maheshwar' => searchWiki('Maheshwar Ghats Narmada Fort')
];

file_put_contents(__DIR__ . '/wiki_results.json', json_encode($results, JSON_PRETTY_PRINT));
echo "Saved results to bin/wiki_results.json\n";
foreach ($results as $k => $v) {
    echo "$k: " . count($v) . " images found\n";
}
