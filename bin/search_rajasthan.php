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
            if (($info['mime'] === 'image/jpeg' || $info['mime'] === 'image/png') && $info['width'] >= 800 && $info['width'] >= $info['height']) {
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

$queries = [
    'khatushyam' => ['Khatu Shyam Temple', 'Khatushyamji'],
    'sawariyaseth' => ['Sanwaliya', 'Sanwaliaji', 'Mandaphia'],
    'chittorgarh' => ['Chittorgarh Fort', 'Vijay Stambh Chittorgarh'],
    'jaipur' => ['Hawa Mahal Jaipur', 'Amber Fort Jaipur'],
    'udaipur' => ['City Palace Udaipur', 'Lake Pichola Udaipur'],
    'rajasthan' => ['Jaisalmer Fort', 'Mehrangarh Fort Jodhpur'],
    'dwarka' => ['Dwarkadhish Temple Dwarka'],
];

$out = [];
foreach ($queries as $key => $terms) {
    $out[$key] = [];
    foreach ($terms as $t) {
        $found = searchWiki($t);
        $out[$key] = array_merge($out[$key], $found);
    }
    echo "$key: " . count($out[$key]) . " images\n";
}

file_put_contents(__DIR__ . '/wiki_rajasthan.json', json_encode($out, JSON_PRETTY_PRINT));
