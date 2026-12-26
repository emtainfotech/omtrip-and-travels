<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// 1. Update primary_image on all 5 vehicles to pure white PNGs
$vehicleUpdates = [
    'force-urbania'            => '/assets/images/vehicles/urbania.png',
    'maharaja-tempo-traveller' => '/assets/images/vehicles/maharaja-tempo-traveller.png',
    'tempo-traveller'          => '/assets/images/vehicles/tempo-traveller.png',
    'innova-crysta'            => '/assets/images/vehicles/innova-crysta.png',
    'toyota-fortuner'          => '/assets/images/vehicles/fortuner.png',
];

$updVeh = $pdo->prepare("UPDATE vehicles SET primary_image = ?, og_image = ?, updated_at = CURRENT_TIMESTAMP WHERE slug = ?");
foreach ($vehicleUpdates as $slug => $img) {
    $updVeh->execute([$img, $img, $slug]);
    echo "Updated vehicle {$slug} -> {$img}\n";
}

// 2. Populate vehicle_images with Exterior + Interior + Dashboard PNGs
$pdo->exec("DELETE FROM vehicle_images");

$vehIdStmt = $pdo->prepare("SELECT id FROM vehicles WHERE slug = ? LIMIT 1");
$insImg    = $pdo->prepare("INSERT INTO vehicle_images (vehicle_id, image_path, alt_text, sort_order, is_primary) VALUES (?, ?, ?, ?, ?)");

$galleryMap = [
    'force-urbania' => [
        ['/assets/images/vehicles/urbania.png',           'Force Urbania White Exterior View', 1, 1],
        ['/assets/images/vehicles/urbania-scenic.png',    'Force Urbania White Luxury Coach Real Exterior', 2, 0],
        ['/assets/images/vehicles/urbania-interior.png',  'Force Urbania Luxury Passenger Cabin Interior', 3, 0],
        ['/assets/images/vehicles/urbania-seats.png',     'Force Urbania Individual Reclining Seats', 4, 0],
        ['/assets/images/vehicles/urbania-dashboard.png', 'Force Urbania Cockpit & Dashboard', 5, 0],
    ],
    'maharaja-tempo-traveller' => [
        ['/assets/images/vehicles/maharaja-tempo-traveller.png',            'Maharaja Tempo Traveller White Exterior', 1, 1],
        ['/assets/images/vehicles/maharaja-scenic.png',                     'Maharaja Tempo Traveller Luxury Coach Scenic View', 2, 0],
        ['/assets/images/vehicles/maharaja-tempo-traveller-interior.png',   'Maharaja 1x1 VIP Captain Seats & LED Cabin Interior', 3, 0],
        ['/assets/images/vehicles/maharaja-tempo-traveller-interior-2.png', 'Maharaja Tempo Traveller Pushback Seats View', 4, 0],
        ['/assets/images/vehicles/tempo-traveller-dashboard.png',           'Maharaja Tempo Traveller Driver Cockpit', 5, 0],
    ],
    'tempo-traveller' => [
        ['/assets/images/vehicles/tempo-traveller.png',           'Force Tempo Traveller White Exterior View', 1, 1],
        ['/assets/images/vehicles/tempo-scenic.png',              'Force Tempo Traveller N Highway Tour View', 2, 0],
        ['/assets/images/vehicles/tempo-traveller-interior.png',  'Tempo Traveller Pushback Passenger Seats Interior', 3, 0],
        ['/assets/images/vehicles/tempo-traveller-dashboard.png', 'Tempo Traveller Front Cockpit & AC Dashboard', 4, 0],
    ],
    'innova-crysta' => [
        ['/assets/images/vehicles/innova-crysta.png',           'Toyota Innova Crysta Super White Exterior View', 1, 1],
        ['/assets/images/vehicles/innova-crysta-interior.png',  'Toyota Innova Crysta Luxury Captain Seats Interior', 2, 0],
        ['/assets/images/vehicles/innova-crysta-dashboard.png', 'Toyota Innova Crysta Dashboard & Infotainment', 3, 0],
    ],
    'toyota-fortuner' => [
        ['/assets/images/vehicles/fortuner.png',           'Toyota Fortuner White Exterior Side Profile', 1, 1],
        ['/assets/images/vehicles/fortuner-interior.png',  'Toyota Fortuner Leather Cabin Seats Interior', 2, 0],
        ['/assets/images/vehicles/fortuner-dashboard.png', 'Toyota Fortuner Cockpit & Interior Dashboard', 3, 0],
    ],
];

foreach ($galleryMap as $slug => $imgs) {
    $vehIdStmt->execute([$slug]);
    $vid = $vehIdStmt->fetchColumn();
    if (!$vid) continue;
    foreach ($imgs as [$path, $alt, $sort, $isPrim]) {
        $insImg->execute([(int)$vid, $path, $alt, $sort, $isPrim]);
    }
    echo "Inserted " . count($imgs) . " exterior/interior images for {$slug}\n";
}

// 3. Update gallery_items (replace old jpgs + add interior showcases)
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/urbania.png' WHERE image_path LIKE '%urbania%'");
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/maharaja-tempo-traveller.png' WHERE image_path LIKE '%maharaja-tempo-traveller%'");
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/tempo-traveller.png' WHERE image_path LIKE '%/tempo-traveller.%'");
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/innova-crysta.png' WHERE image_path LIKE '%innova-crysta%'");
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/fortuner.png' WHERE image_path LIKE '%fortuner%'");

$interiorGallery = [
    ['Force Urbania 17-Seater Luxury Cabin Interior', '/assets/images/vehicles/urbania-interior.png', 'Force Urbania Luxury Interior', 'Fleet Interior', 13],
    ['Maharaja 1x1 VIP Recliner & Ambient Roof Cabin', '/assets/images/vehicles/maharaja-tempo-traveller-interior.png', 'Maharaja Tempo Traveller 1x1 Interior', 'Fleet Interior', 14],
    ['Tempo Traveller Comfortable Pushback Seating', '/assets/images/vehicles/tempo-traveller-interior.png', 'Tempo Traveller Passenger Cabin Interior', 'Fleet Interior', 15],
    ['Toyota Innova Crysta Premium Captain Seats', '/assets/images/vehicles/innova-crysta-interior.png', 'Innova Crysta Cabin Interior', 'Fleet Interior', 16],
    ['Toyota Fortuner Plush Leather Interior', '/assets/images/vehicles/fortuner-interior.png', 'Toyota Fortuner Rear & Cabin Interior', 'Fleet Interior', 17],
    ['Force Urbania Modified Luxury Executive Exterior', '/assets/images/vehicles/urbania-scenic.png', 'White Force Urbania Luxury Exterior', 'Our Fleet', 18],
    ['Maharaja Luxury AC Coach on Outstation Tour', '/assets/images/vehicles/maharaja-scenic.png', 'White Maharaja Tempo Traveller Scenic Tour', 'Our Fleet', 19],
    ['Force Tempo Traveller N Highway Tour', '/assets/images/vehicles/tempo-scenic.png', 'White Force Tempo Traveller Riverfront Highway', 'Our Fleet', 20],
];

$chkGal = $pdo->prepare("SELECT id FROM gallery_items WHERE image_path = ? LIMIT 1");
$insGal = $pdo->prepare("INSERT INTO gallery_items (title, image_path, alt_text, category, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
foreach ($interiorGallery as $g) {
    $chkGal->execute([$g[1]]);
    if (!$chkGal->fetchColumn()) {
        $insGal->execute($g);
        echo "Added gallery interior item: {$g[0]}\n";
    }
}

// 4. Update blog_posts & pages_seo references
$pdo->exec("UPDATE blog_posts SET featured_image = '/assets/images/vehicles/urbania.png' WHERE featured_image LIKE '%urbania%'");
$pdo->exec("UPDATE pages_seo SET og_image = REPLACE(og_image, '/assets/images/vehicles/urbania-white.jpg', '/assets/images/vehicles/urbania.png')");

echo "Database updated cleanly to original white-background PNGs & interiors!\n";
