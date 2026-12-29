<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// EnsureTempo Traveller category exists
$catStmt = $pdo->prepare("SELECT id FROM vehicle_categories WHERE slug = ? LIMIT 1");
$catStmt->execute(['tempo-traveller']);
$ttCatId = (int)($catStmt->fetchColumn() ?: 2);
$catStmt->execute(['urbania']);
$urbCatId = (int)($catStmt->fetchColumn() ?: 1);
$catStmt->execute(['suv']);
$suvCatId = (int)($catStmt->fetchColumn() ?: 3);

// 1. Upsert all fleet vehicles (preserving existing ones & adding 14+1, 16+1, 25+1)
$vehiclesSpec = [
    [
        'slug'        => 'force-urbania',
        'category_id' => $urbCatId,
        'name'        => 'Force Urbania',
        'seats'       => 17,
        'luggage'     => '15-18 Suitcases + Boot Space',
        'short_desc'  => 'Next-gen 17-seater Force Urbania with individual AC vents, USB charging sockets, and silent European-style cabin.',
        'desc'        => '<p>The Force Urbania is Indore\'s most demanded luxury group transport van. Designed with world-class safety, individual AC vents, USB charging sockets at each seat, and silent cabin acoustics for long outstation journeys.</p>',
        'features'    => ['17 Reclining Seats', 'Individual AC Vents', 'Spacious Legroom', 'USB Charging', 'Music System', 'LED Ambient Lighting'],
        'ideal_for'   => ['Family Trips', 'Corporate Tours', 'Weddings', 'Pilgrimage'],
        'primary_img' => '/assets/images/vehicles/urbania.png',
        'sort_order'  => 1,
        'meta_title'  => 'Force Urbania 17 Seater on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book luxury 17-seater white Force Urbania on rent in Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Rajasthan & corporate tours.',
    ],
    [
        'slug'        => 'maharaja-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => 'Maharaja Tempo Traveller',
        'seats'       => 12,
        'luggage'     => '12-15 Medium Bags / Rooftop Carrier',
        'short_desc'  => 'Ultra-luxury 1x1 VIP seating Maharaja Tempo Traveller with plush captain recliners and ambient LED ceiling.',
        'desc'        => '<p>Experience first-class road travel in our 12-Seater 1x1 VIP Maharaja Tempo Traveller. Equipped with wide leather recliner captain seats, mood LED ceiling, dual-zone chilling AC, curtains, and ample luggage capacity.</p>',
        'features'    => ['1x1 VIP Seats', 'AC + LED Roof', 'Executive Recliners', 'USB Charging', 'Music System', 'Wi-Fi & TV'],
        'ideal_for'   => ['VIP Movement', 'Royal Weddings', 'Luxury Pilgrimages', 'Corporate Delegates'],
        'primary_img' => '/assets/images/vehicles/maharaja-tempo-traveller.png',
        'sort_order'  => 2,
        'meta_title'  => '12 Seater Maharaja Tempo Traveller Hire in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire 1x1 luxury Maharaja Tempo Traveller 12-seater in Indore with pushback captain seats and chilling AC.',
    ],
    [
        'slug'        => '14-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '14+1 Seater Tempo Traveller',
        'seats'       => 14,
        'luggage'     => '14-16 Bags + Rooftop Carrier',
        'short_desc'  => 'Comfortable 14+1 Seater Force Tempo Traveller featuring quilted beige pushback seats, chilling AC, USB charging, and music system.',
        'desc'        => '<p>Our 14+1 Seater Tempo Traveller is ideal for family pilgrimages and outstation group tours across Ujjain Mahakaleshwar, Omkareshwar, Maheshwar, Pachmarhi, Khatu Shyam Ji, Jaipur, and Ayodhya. Designed with diamond-stitched luxury pushback seating, individual AC louvers, curtains, and spacious aisle walk-through.</p>',
        'features'    => ['14+1 Pushback Seats', 'Powerful Dual AC', 'USB Charging Ports', 'Individual AC Vents', 'Music System', 'Ample Luggage Space'],
        'ideal_for'   => ['Mahakaleshwar & Omkareshwar', 'Khatu Shyam & Jaipur', 'Family Tours', 'Pachmarhi Getaways'],
        'primary_img' => '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',
        'sort_order'  => 3,
        'meta_title'  => '14+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book OM Trip and Travels 14+1 Seater AC Tempo Traveller in Indore with luxury pushback seats for Ujjain, Omkareshwar, Khatu Shyam Ji & Jaipur tours.',
    ],
    [
        'slug'        => '16-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '16+1 Seater Tempo Traveller',
        'seats'       => 16,
        'luggage'     => '16-18 Suitcases + Carrier',
        'short_desc'  => 'Spacious 16+1 Seater Force Tempo Traveller with high-roof cabin, overhead storage racks, individual AC vents, and cushioned headrests.',
        'desc'        => '<p>Travel together effortlessly in our 16+1 Seater AC Tempo Traveller. Crafted for mid-sized families, friends, and spiritual groups touring Statue of Unity, Mathura-Vrindavan, Agra, Bhedaghat, and Rajasthan circuits with overhead cabin racks, panoramic curtains, and comfortable reclining seats.</p>',
        'features'    => ['16+1 Reclining Seats', 'High-Roof Cabin', 'Individual AC Vents', 'Overhead Storage', 'Premium Audio System', 'GPS Tracked'],
        'ideal_for'   => ['Group Tours', 'Mathura & Agra Circuit', 'Wedding Guest Transfers', 'Corporate Offsites'],
        'primary_img' => '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',
        'sort_order'  => 4,
        'meta_title'  => '16+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire 16+1 Seater luxury AC Tempo Traveller in Indore for group tours, college trips, weddings, and all-India highway travel.',
    ],
    [
        'slug'        => '25-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '25+1 Seater Tempo Traveller',
        'seats'       => 25,
        'luggage'     => '25+ Suitcases + Separate Luggage Boot',
        'short_desc'  => 'Heavy-duty 25+1 Seater AC Coach Traveller for large wedding parties, corporate teams, school trips, and pan-India yatras.',
        'desc'        => '<p>Our 25+1 Seater Tempo Traveller Coach delivers unmatched space and comfort for large groups up to 25 passengers. Built for long highway and hill journeys including Ladakh, Vaishno Devi, Mount Abu, Nainital, and Kerala, featuring wooden-finish flooring, branded ergonomic seats, overhead luggage bays, and high-capacity roof AC.</p>',
        'features'    => ['25+1 Coach Seating', 'High-Capacity AC', 'Overhead Luggage Racks', 'Wooden Finish Flooring', 'Public Address & Music', 'Long-Route Suspension'],
        'ideal_for'   => ['Large Wedding Baraat', 'Corporate Group Tours', 'College Excursions', 'Long All-India Yatras'],
        'primary_img' => '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',
        'sort_order'  => 5,
        'meta_title'  => '25+1 Seater Tempo Traveller & Mini Bus on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book 25+1 Seater AC Tempo Traveller coach in Indore for weddings, corporate outings, pilgrimages, and long-distance group travel.',
    ],
    [
        'slug'        => 'innova-crysta',
        'category_id' => $suvCatId,
        'name'        => 'Innova Crysta',
        'seats'       => 7,
        'luggage'     => '5-6 Large Bags',
        'short_desc'  => 'Toyota Innova Crysta 7/8 seater — the gold standard for executive and family road trips from Indore.',
        'desc'        => '<p>Experience effortless long journeys to Ujjain, Omkareshwar, Bhopal, or Pachmarhi in our super-white Toyota Innova Crysta with plush beige leather captain seats, touchscreen infotainment, and dual-zone automatic climate control.</p>',
        'features'    => ['7 / 8 Seats', 'Dual-Zone AC', 'Captain Seats', 'Touchscreen Infotainment', 'GPS Tracked'],
        'ideal_for'   => ['Family Travel', 'Outstation Trips', 'Business Travel', 'Airport Taxi'],
        'primary_img' => '/assets/images/vehicles/innova-crysta.png',
        'sort_order'  => 6,
        'meta_title'  => 'Toyota Innova Crysta on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book white Toyota Innova Crysta with captain seats in Indore for airport pickups, Ujjain darshan, corporate travel & family trips.',
    ],
    [
        'slug'        => 'toyota-fortuner',
        'category_id' => $suvCatId,
        'name'        => 'Toyota Fortuner',
        'seats'       => 7,
        'luggage'     => '5 Suitcases',
        'short_desc'  => 'Dominant luxury SUV Toyota Fortuner 4x4 for VIP arrivals, executive travel, and royal wedding processions.',
        'desc'        => '<p>Premium Toyota Fortuner in pristine super white, featuring chamois/tan leather upholstery, ventilated front seats, automatic climate control, and commanding road presence for VIPs and weddings.</p>',
        'features'    => ['7 Seats', 'Dual-Zone Climate Control', 'Tan Leather Interior', '4WD Capability', 'Premium Infotainment'],
        'ideal_for'   => ['VIP Travel', 'Weddings', 'Corporate & Long Tours', 'Airport VIP'],
        'primary_img' => '/assets/images/vehicles/fortuner.png',
        'sort_order'  => 7,
        'meta_title'  => 'Toyota Fortuner Luxury SUV Rental in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire white Toyota Fortuner SUV in Indore for weddings, VIP guests, corporate executives, and outstation luxury road trips.',
    ],
    [
        'slug'        => 'tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => 'Tempo Traveller (12 / 17 Seater)',
        'seats'       => 17,
        'luggage'     => '12-16 Bags + Carrier',
        'short_desc'  => 'Classic 12 to 17 seater AC Force Traveller N with pushback seating and high-roof cabin for MP & Rajasthan tours.',
        'desc'        => '<p>Our Force Tempo Travellers are meticulously maintained and sanitized. Featuring pushback executive seats, separate luggage compartment, charging points, and entertainment screen.</p>',
        'features'    => ['12 / 17 Seats', 'Dual AC', 'Pushback Seats', 'Luggage Space', 'Music System'],
        'ideal_for'   => ['Group Tours', 'School/College Trips', 'Religious Yatra', 'Family Outstation'],
        'primary_img' => '/assets/images/vehicles/tempo-traveller.png',
        'sort_order'  => 8,
        'meta_title'  => '12 & 17 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Reliable 12 and 17 seater AC Tempo Traveller rental in Indore for Ujjain, Omkareshwar, Mandu, Pachmarhi & Rajasthan tours.',
    ],
];

$findVeh = $pdo->prepare("SELECT id FROM vehicles WHERE slug = ? LIMIT 1");
$updVeh  = $pdo->prepare("
    UPDATE vehicles
       SET category_id = ?, name = ?, seats = ?, luggage_capacity = ?,
           short_description = ?, description = ?, features = ?, ideal_for = ?,
           primary_image = ?, og_image = ?, is_featured = 1, is_active = 1,
           sort_order = ?, meta_title = ?, meta_description = ?, updated_at = CURRENT_TIMESTAMP
     WHERE slug = ?
");
$insVeh  = $pdo->prepare("
    INSERT INTO vehicles
        (category_id, name, slug, short_description, description, seats, luggage_capacity,
         has_ac, features, ideal_for, starting_price, price_note, primary_image, og_image,
         is_featured, sort_order, is_active, meta_title, meta_description)
    VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, NULL, 'On Request — Best Price Guaranteed', ?, ?, 1, ?, 1, ?, ?)
");

$vehIds = [];
foreach ($vehiclesSpec as $v) {
    $findVeh->execute([$v['slug']]);
    $existingId = $findVeh->fetchColumn();
    $fJson = json_encode($v['features']);
    $iJson = json_encode($v['ideal_for']);
    if ($existingId) {
        $updVeh->execute([
            $v['category_id'], $v['name'], $v['seats'], $v['luggage'],
            $v['short_desc'], $v['desc'], $fJson, $iJson,
            $v['primary_img'], $v['primary_img'], $v['sort_order'],
            $v['meta_title'], $v['meta_desc'], $v['slug']
        ]);
        $vehIds[$v['slug']] = (int)$existingId;
        echo "Updated vehicle: {$v['name']} ({$v['slug']})\n";
    } else {
        $insVeh->execute([
            $v['category_id'], $v['name'], $v['slug'],
            $v['short_desc'], $v['desc'], $v['seats'], $v['luggage'],
            $fJson, $iJson, $v['primary_img'], $v['primary_img'],
            $v['sort_order'], $v['meta_title'], $v['meta_desc']
        ]);
        $vehIds[$v['slug']] = (int)$pdo->lastInsertId();
        echo "Inserted new vehicle: {$v['name']} ({$v['slug']})\n";
    }
}

// 2. Rebuild vehicle_images with all 33 RAR images + existing studio/interior PNGs
$pdo->exec("DELETE FROM vehicle_images");
$insImg = $pdo->prepare("INSERT INTO vehicle_images (vehicle_id, image_path, alt_text, sort_order, is_primary) VALUES (?, ?, ?, ?, ?)");

$galleryMap = [
    'force-urbania' => [
        ['/assets/images/vehicles/urbania.png',           'Force Urbania White Exterior Studio View', 1],
        ['/assets/images/vehicles/urbania-scenic.png',    'Force Urbania White Luxury Coach Exterior', 2],
        ['/assets/images/vehicles/urbania-interior.png',  'Force Urbania Luxury Passenger Cabin Interior', 3],
        ['/assets/images/vehicles/urbania-seats.png',     'Force Urbania Individual Reclining Seats', 4],
        ['/assets/images/vehicles/urbania-dashboard.png', 'Force Urbania Cockpit & Dashboard', 5],
    ],
    'maharaja-tempo-traveller' => [
        ['/assets/images/vehicles/maharaja-tempo-traveller.png',            'Maharaja Tempo Traveller White Exterior', 1],
        ['/assets/images/vehicles/maharaja-scenic.png',                     'Maharaja Tempo Traveller Luxury Coach Scenic View', 2],
        ['/assets/images/vehicles/maharaja-tempo-traveller-interior.png',   'Maharaja 1x1 VIP Captain Seats & LED Cabin Interior', 3],
        ['/assets/images/vehicles/maharaja-tempo-traveller-interior-2.png', 'Maharaja Tempo Traveller Pushback Seats View', 4],
        ['/assets/images/vehicles/tempo-traveller-dashboard.png',           'Maharaja Tempo Traveller Driver Cockpit', 5],
    ],
    '14-seater-tempo-traveller' => [
        ['/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',      'OM Traveller 14+1 Seater at Mahakaleshwar Temple Ujjain', 1],
        ['/assets/images/fleet/14-seater/omkareshwar-sunset-traveller-advertisement.jpg', '14+1 Tempo Traveller Omkareshwar Sunset Tour', 2],
        ['/assets/images/fleet/14-seater/khatushyam-ji-temple-journey.jpg',              '14+1 Tempo Traveller Khatu Shyam Ji Temple Journey', 3],
        ['/assets/images/fleet/14-seater/jaipur-traveller-at-amber-fort.jpg',            '14+1 Tempo Traveller at Amber Fort Jaipur', 4],
        ['/assets/images/fleet/14-seater/maheshwar-sunset-journey-by-traveller.jpg',     '14+1 Tempo Traveller Maheshwar Narmada Ghat', 5],
        ['/assets/images/fleet/14-seater/panchmarhi-getaway-with-om-traveller.jpg',      '14+1 Tempo Traveller Pachmarhi Hills Getaway', 6],
        ['/assets/images/fleet/14-seater/ayodhya-temple-tour-traveller-van.jpg',         '14+1 Tempo Traveller Ayodhya Temple Tour', 7],
        ['/assets/images/fleet/14-seater/premium-14-1-tempo-traveller-interior.jpg',     'Premium 14+1 Tempo Traveller Diamond Quilted Cabin Interior', 8],
        ['/assets/images/fleet/14-seater/beige-luxury-minibus-interior.jpg',             '14+1 Seater Beige Luxury Reclining Cabin Interior', 9],
        ['/assets/images/fleet/14-seater/luxury-minibus-cabin-interior.jpg',             '14+1 Seater Luxury AC & LED Lighting Interior', 10],
    ],
    '16-seater-tempo-traveller' => [
        ['/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',              '16+1 Seater Tempo Traveller at Buland Darwaza', 1],
        ['/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg',            '16+1 Seater Tempo Traveller Dhuandhar Waterfall Tour', 2],
        ['/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg',                   '16+1 Seater Tempo Traveller Mathura Vrindavan Yatra', 3],
        ['/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg',         '16+1 Seater Tempo Traveller Statue of Unity Tour', 4],
        ['/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg',                 'OM Trip and Travels 16+1 Branded Luxury Cabin Interior', 5],
        ['/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg',   '16+1 Seater Spacious Aisle & Luggage Racks Interior', 6],
    ],
    '25-seater-tempo-traveller' => [
        ['/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',               '25+1 Seater OM Tempo Traveller Ladakh Highway Tour', 1],
        ['/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',         '25+1 Seater OM Tempo Traveller Vaishno Devi Yatra', 2],
        ['/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',         '25+1 Seater OM Tempo Traveller Mount Abu Tour', 3],
        ['/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg',               '25+1 Seater OM Tempo Traveller Nainital Lake Tour', 4],
        ['/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg',          '25+1 Seater OM Tempo Traveller Kerala Tour', 5],
        ['/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg',   '25+1 Seater OM Trip and Travels Luxury Coach Interior', 6],
        ['/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg',               '25+1 Seater Branded Pushback Seating Interior', 7],
    ],
    'innova-crysta' => [
        ['/assets/images/vehicles/innova-crysta.png',                              'Toyota Innova Crysta White Studio Exterior', 1],
        ['/assets/images/fleet/innova/toyota-innova-by-the-red-fort.jpg',          'OM Trip and Travels Innova Crysta at Red Fort', 2],
        ['/assets/images/fleet/innova/white-innova-crysta-on-a-green-road.jpg',    'White Innova Crysta Outstation Highway Tour', 3],
        ['/assets/images/fleet/innova/white-toyota-innova-crysta-on-scenic-road.jpg', 'White Toyota Innova Crysta Scenic Valley Drive', 4],
        ['/assets/images/fleet/innova/spacious-toyota-innova-crysta-interior.jpg', 'Spacious Toyota Innova Crysta Beige Leather Interior', 5],
        ['/assets/images/fleet/innova/toyota-innova-crysta-cabin-view.jpg',        'Toyota Innova Crysta Dashboard & Steering Cabin', 6],
    ],
    'toyota-fortuner' => [
        ['/assets/images/vehicles/fortuner.png',                                                    'Toyota Fortuner White Exterior Profile', 1],
        ['/assets/images/fleet/fortuner/white-fortuner-by-goa-coast.jpg',                           'OM Trip and Travels White Fortuner Coastal Drive', 2],
        ['/assets/images/fleet/fortuner/white-fortuner-by-kerala-backwaters.jpg',                   'White Toyota Fortuner Luxury Backwaters Drive', 3],
        ['/assets/images/fleet/fortuner/white-toyota-fortuner-by-goa-beach.jpg',                    'White Toyota Fortuner VIP Beach Tour', 4],
        ['/assets/images/fleet/fortuner/toyota-fortuner-tan-leather-cabin-by-kerala-backwaters.jpg', 'Toyota Fortuner Tan Leather Passenger Cabin', 5],
        ['/assets/images/fleet/fortuner/toyota-fortuner-cabin-at-tropical-sunset.jpg',              'Toyota Fortuner Front Cockpit & Infotainment Dashboard', 6],
    ],
    'tempo-traveller' => [
        ['/assets/images/vehicles/tempo-traveller.png',           'Force Tempo Traveller N White Exterior', 1],
        ['/assets/images/vehicles/tempo-scenic.png',              'Force Tempo Traveller N Highway Tour View', 2],
        ['/assets/images/vehicles/tempo-traveller-interior.png',  'Tempo Traveller Pushback Passenger Seats Interior', 3],
        ['/assets/images/vehicles/tempo-traveller-dashboard.png', 'Tempo Traveller Front Cockpit & AC Dashboard', 4],
    ],
];

$totalInserted = 0;
foreach ($galleryMap as $slug => $imgs) {
    $vid = $vehIds[$slug] ?? 0;
    if (!$vid) continue;
    foreach ($imgs as $idx => [$path, $alt, $sort]) {
        $insImg->execute([$vid, $path, $alt, $sort, $idx === 0 ? 1 : 0]);
        $totalInserted++;
    }
}
echo "Inserted {$totalInserted} total vehicle_images rows across " . count($galleryMap) . " vehicles.\n";

// 3. Add all 33 RAR images to gallery_items (skip duplicates)
$chkGal = $pdo->prepare("SELECT id FROM gallery_items WHERE image_path = ? LIMIT 1");
$insGal = $pdo->prepare("INSERT INTO gallery_items (title, image_path, alt_text, category, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");

$rarGalleryCatMap = [
    '14-seater-tempo-traveller' => '14+1 Seater',
    '16-seater-tempo-traveller' => '16+1 Seater',
    '25-seater-tempo-traveller' => '25+1 Seater',
    'innova-crysta'             => 'Innova Crysta',
    'toyota-fortuner'           => 'Toyota Fortuner',
];

$gSort = 30;
$addedGal = 0;
foreach ($rarGalleryCatMap as $slug => $catLabel) {
    foreach ($galleryMap[$slug] as [$path, $alt, $_]) {
        if (strpos($path, '/assets/images/fleet/') !== 0) continue;
        $chkGal->execute([$path]);
        if (!$chkGal->fetchColumn()) {
            $insGal->execute([$alt, $path, $alt, $catLabel, $gSort++]);
            $addedGal++;
        }
    }
}
echo "Added {$addedGal} new gallery items from Downloads.rar.\n";
