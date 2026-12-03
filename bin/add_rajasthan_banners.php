<?php
/**
 * bin/add_rajasthan_banners.php
 * Downloads authentic high-res Rajasthan photos (3000px-7900px wide),
 * crops them to 1920x960 for full-width hero slider, and inserts/updates
 * them in the `banners` table.
 */

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

use App\Core\Database;

function downloadAndCropBanner(string $srcUrl, string $destPath, int $targetW = 1920, int $targetH = 960): bool
{
    echo "Fetching: $srcUrl\n";
    $opts = [
        'http' => [
            'header' => "User-Agent: OmTripAndTravelsBot/1.0 (info@omtripandtravels.com)\r\n",
            'timeout' => 45,
        ],
    ];
    $data = @file_get_contents($srcUrl, false, stream_context_create($opts));
    if (!$data) {
        echo "  [ERROR] Failed to download $srcUrl\n";
        return false;
    }

    $tmp = tempnam(sys_get_temp_dir(), 'hbanner_');
    file_put_contents($tmp, $data);

    $info = @getimagesize($tmp);
    if (!$info) {
        @unlink($tmp);
        echo "  [ERROR] Invalid image\n";
        return false;
    }

    $mime = $info['mime'];
    if ($mime === 'image/jpeg' || $mime === 'image/pjpeg') {
        $src = @imagecreatefromjpeg($tmp);
    } elseif ($mime === 'image/png') {
        $src = @imagecreatefrompng($tmp);
    } else {
        @unlink($tmp);
        echo "  [ERROR] Unsupported mime: $mime\n";
        return false;
    }
    @unlink($tmp);

    if (!$src) {
        echo "  [ERROR] Could not decode image\n";
        return false;
    }

    $origW = imagesx($src);
    $origH = imagesy($src);
    $targetRatio = $targetW / $targetH;
    $origRatio = $origW / $origH;

    if ($origRatio > $targetRatio) {
        $cropH = $origH;
        $cropW = (int)round($origH * $targetRatio);
        $cropX = (int)round(($origW - $cropW) / 2);
        $cropY = 0;
    } else {
        $cropW = $origW;
        $cropH = (int)round($origW / $targetRatio);
        $cropX = 0;
        $cropY = (int)round(($origH - $cropH) * 0.35);
    }

    $dst = imagecreatetruecolor($targetW, $targetH);
    imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);
    imagejpeg($dst, $destPath, 92);
    imagedestroy($src);
    imagedestroy($dst);

    echo "  [OK] Saved $destPath (" . filesize($destPath) . " bytes)\n";
    return true;
}

$destDir = __DIR__ . '/../public/assets/images/banners';
if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

$bannerSpecs = [
    [
        'filename' => 'banner-khatu-shyam.jpg',
        'url'      => 'https://upload.wikimedia.org/wikipedia/commons/8/87/Khatu_shyam_temple.jpg',
        'title'    => 'Indore to Khatu Shyam Ji & Salasar Balaji Yatra',
        'subtitle' => 'Divine Darshan in Sikar, Rajasthan with Luxury AC Force Urbania, Maharaja Tempo Traveller & Innova Crysta from Indore.',
        'cta_text' => 'Book Khatu Shyam Tour',
        'cta_url'  => '/packages/indore-to-khatu-shyam-ji',
        'cta_type' => 'link',
        'sort'     => 5,
    ],
    [
        'filename' => 'banner-chittorgarh.jpg',
        'url'      => 'https://upload.wikimedia.org/wikipedia/commons/f/f1/Chittor_Fort_-_Chittorgarh_-_Rajasthan_-_005.jpg',
        'title'    => 'Sanwaliya Seth Mandir & Chittorgarh Fort Darshan',
        'subtitle' => 'Weekend Pilgrimage & Royal Mewar Heritage Trip from Indore via Neemuch in Spacious AC Group Vehicles.',
        'cta_text' => 'View Sanwaliya Seth Tour',
        'cta_url'  => '/packages/indore-to-sanwaliya-seth',
        'cta_type' => 'link',
        'sort'     => 6,
    ],
    [
        'filename' => 'banner-jaipur.jpg',
        'url'      => 'https://upload.wikimedia.org/wikipedia/commons/2/2b/Amber_Fort%2C_Jaipur%2C_20191219_1011_9509.jpg',
        'title'    => 'Indore to Jaipur Pink City, Ajmer & Pushkar Tour',
        'subtitle' => 'Majestic Amber Fort, Hawa Mahal & Sacred Pushkar Lake. Safe Highway Travel for Families & Wedding Groups.',
        'cta_text' => 'Explore Jaipur Tour',
        'cta_url'  => '/packages/indore-to-jaipur',
        'cta_type' => 'link',
        'sort'     => 7,
    ],
    [
        'filename' => 'banner-udaipur.jpg',
        'url'      => 'https://upload.wikimedia.org/wikipedia/commons/d/dd/Lake_Pichola_at_sunset%2C_Udaipur%2C_Rajasthan%2C_India.jpg',
        'title'    => 'Udaipur City of Lakes, Nathdwara & Rajasthan Grand Tour',
        'subtitle' => 'Romantic Lake Pichola, Shrinathji Darshan & Complete Rajasthan Heritage Circuits with 24x7 Travel Support.',
        'cta_text' => 'Explore Rajasthan Tours',
        'cta_url'  => '/packages/indore-to-udaipur-nathdwara',
        'cta_type' => 'link',
        'sort'     => 8,
    ],
];

$db = Database::getInstance()->getPdo();
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$check = $db->prepare("SELECT id FROM banners WHERE image_path = ? LIMIT 1");
$insert = $db->prepare("INSERT INTO banners (title, subtitle, image_path, cta_text, cta_url, cta_type, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
$update = $db->prepare("UPDATE banners SET title = ?, subtitle = ?, cta_text = ?, cta_url = ?, cta_type = ?, sort_order = ?, is_active = 1 WHERE id = ?");

foreach ($bannerSpecs as $b) {
    $destPath = $destDir . '/' . $b['filename'];
    $ok = downloadAndCropBanner($b['url'], $destPath);
    if (!$ok) {
        echo "Skipping DB insert for {$b['filename']} due to download error.\n";
        continue;
    }

    $webPath = '/assets/images/banners/' . $b['filename'];
    $check->execute([$webPath]);
    $existingId = $check->fetchColumn();

    if ($existingId) {
        $update->execute([$b['title'], $b['subtitle'], $b['cta_text'], $b['cta_url'], $b['cta_type'], $b['sort'], $existingId]);
        echo "  [DB] Updated banner ID {$existingId}: {$b['title']}\n";
    } else {
        $insert->execute([$b['title'], $b['subtitle'], $webPath, $b['cta_text'], $b['cta_url'], $b['cta_type'], $b['sort']]);
        echo "  [DB] Inserted banner: {$b['title']}\n";
    }
}

echo "All Rajasthan hero banners ready!\n";
