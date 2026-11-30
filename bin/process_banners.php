<?php
/**
 * bin/process_banners.php
 * Downloads authentic high-res photos and prepares banners (1920x960) with GD.
 */

function downloadAndCrop($srcUrl, $destPath, $targetW = 1920, $targetH = 960) {
    echo "Fetching: $srcUrl\n";
    $opts = [
        'http' => [
            'header' => "User-Agent: OmTripAndTravelsBot/1.0 (info@omtripandtravels.com)\r\n",
            'timeout' => 30
        ]
    ];
    $data = @file_get_contents($srcUrl, false, stream_context_create($opts));
    if (!$data) {
        echo "Failed to download $srcUrl\n";
        return false;
    }
    
    $tmp = tempnam(sys_get_temp_dir(), 'banner_');
    file_put_contents($tmp, $data);
    
    $imgInfo = getimagesize($tmp);
    if (!$imgInfo) {
        @unlink($tmp);
        echo "Invalid image data\n";
        return false;
    }
    
    $mime = $imgInfo['mime'];
    if ($mime === 'image/jpeg' || $mime === 'image/pjpeg') {
        $src = imagecreatefromjpeg($tmp);
    } elseif ($mime === 'image/png') {
        $src = imagecreatefrompng($tmp);
    } else {
        @unlink($tmp);
        echo "Unsupported mime: $mime\n";
        return false;
    }
    @unlink($tmp);
    
    if (!$src) {
        echo "Failed to create image resource\n";
        return false;
    }
    
    $origW = imagesx($src);
    $origH = imagesy($src);
    
    // Calculate crop rectangle to fit target aspect ratio
    $targetRatio = $targetW / $targetH;
    $origRatio = $origW / $origH;
    
    if ($origRatio > $targetRatio) {
        // Original is wider than target -> crop width
        $cropH = $origH;
        $cropW = (int)round($origH * $targetRatio);
        $cropX = (int)round(($origW - $cropW) / 2);
        $cropY = 0;
    } else {
        // Original is taller than target -> crop height
        $cropW = $origW;
        $cropH = (int)round($origW / $targetRatio);
        $cropX = 0;
        $cropY = (int)round(($origH - $cropH) * 0.35); // Focus slightly towards upper half for temples/monuments
    }
    
    $dst = imagecreatetruecolor($targetW, $targetH);
    // Smooth resampling
    imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);
    
    // Save as JPEG with 92% quality
    imagejpeg($dst, $destPath, 92);
    imagedestroy($src);
    imagedestroy($dst);
    
    echo "Saved: $destPath (" . filesize($destPath) . " bytes)\n";
    return true;
}

$destDir = __DIR__ . '/../public/assets/images/banners';
if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

// 1. Ujjain: Real Mahakaleshwar Temple
$ujjainUrl = 'https://upload.wikimedia.org/wikipedia/commons/7/75/Mahakaleshwar_Temple%2C_Ujjain.jpg';
downloadAndCrop($ujjainUrl, $destDir . '/banner-ujjain.jpg');

// 2. Omkareshwar: Real Narmada river and Omkareshwar temple
$omkareshwarUrl = 'https://upload.wikimedia.org/wikipedia/commons/9/93/Wiki-voyage-header-omkareshwar.jpg';
downloadAndCrop($omkareshwarUrl, $destDir . '/banner-omkareshwar.jpg');

// 3. Bhopal / Sanchi: Real Great Stupa at Sanchi / Upper Lake
$bhopalUrl = 'https://upload.wikimedia.org/wikipedia/commons/1/14/Eastern_Gateway_of_The_Great_stupa%2C_Sanchi_02.jpg';
downloadAndCrop($bhopalUrl, $destDir . '/banner-bhopal.jpg');

// 4. Maheshwar: Real Ahilya Fort and Narmada Ghats
$maheshwarUrl = 'https://upload.wikimedia.org/wikipedia/commons/3/39/Maheshwar_fort.JPG';
downloadAndCrop($maheshwarUrl, $destDir . '/banner-maharaja-fleet.jpg');

// Also update banner-1, banner-2, banner-3 aliases
copy($destDir . '/banner-ujjain.jpg', $destDir . '/banner-1.jpg');
copy($destDir . '/banner-omkareshwar.jpg', $destDir . '/banner-2.jpg');
copy($destDir . '/banner-bhopal.jpg', $destDir . '/banner-3.jpg');

echo "All banners processed successfully!\n";
