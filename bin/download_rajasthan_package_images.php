<?php
/**
 * bin/download_rajasthan_package_images.php
 * Downloads authentic Wikimedia Commons images for Rajasthan & Dwarka tour packages
 * and resizes/crops them to uniform 960x640 (3:2) landscape cards.
 */

function downloadAndFormat(string $srcUrl, string $destPath, int $targetW = 960, int $targetH = 640): bool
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

    $tmp = tempnam(sys_get_temp_dir(), 'pkg_');
    file_put_contents($tmp, $data);

    $info = @getimagesize($tmp);
    if (!$info) {
        @unlink($tmp);
        echo "  [ERROR] Invalid image data\n";
        return false;
    }

    $mime = $info['mime'];
    if ($mime === 'image/jpeg' || $mime === 'image/pjpeg') {
        $src = @imagecreatefromjpeg($tmp);
    } elseif ($mime === 'image/png') {
        $src = @imagecreatefrompng($tmp);
    } else {
        @unlink($tmp);
        echo "  [ERROR] Unsupported MIME: $mime\n";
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
        $cropY = (int)round(($origH - $cropH) * 0.4);
    }

    $dst = imagecreatetruecolor($targetW, $targetH);
    imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);
    imagejpeg($dst, $destPath, 90);
    imagedestroy($src);
    imagedestroy($dst);

    echo "  [OK] Saved $destPath (" . filesize($destPath) . " bytes)\n";
    return true;
}

$destDir = __DIR__ . '/../public/assets/images/packages';
if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

$images = [
    'khatu-shyam.jpg'    => 'https://upload.wikimedia.org/wikipedia/commons/8/87/Khatu_shyam_temple.jpg',
    'sanwaliya-seth.jpg' => 'https://upload.wikimedia.org/wikipedia/commons/1/10/Shri_Sanwaliaji.JPG',
    'chittorgarh.jpg'    => 'https://upload.wikimedia.org/wikipedia/commons/f/f1/Chittor_Fort_-_Chittorgarh_-_Rajasthan_-_005.jpg',
    'jaipur.jpg'         => 'https://upload.wikimedia.org/wikipedia/commons/4/41/East_facade_Hawa_Mahal_Jaipur_from_ground_level_%28July_2022%29_-_img_01.jpg',
    'udaipur.jpg'        => 'https://upload.wikimedia.org/wikipedia/commons/7/74/20191207_Lake_Pichola%2C_City_Palace%2C_Udaipur%2C_1516_7254.jpg',
    'rajasthan.jpg'      => 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Jaisalmer_Fort%2C_India.jpg',
    'dwarka.jpg'         => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Dwarkadhish_Temple%2C_Dwarka%2C_Gujarat.JPG',
];

$allOk = true;
foreach ($images as $file => $url) {
    $ok = downloadAndFormat($url, $destDir . '/' . $file);
    if (!$ok) $allOk = false;
}

echo $allOk ? "All package images ready!\n" : "Some downloads failed.\n";
