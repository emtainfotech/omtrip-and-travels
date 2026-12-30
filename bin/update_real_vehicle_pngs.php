<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$catStmt = $pdo->prepare("SELECT id FROM vehicle_categories WHERE slug = ? LIMIT 1");
$catStmt->execute(['urbania']);
$urbCatId = (int)($catStmt->fetchColumn() ?: 1);
$pdo->exec("UPDATE vehicle_categories SET is_active = 1 WHERE slug = 'urbania'");
$catStmt->execute(['tempo-traveller']);
$ttCatId = (int)($catStmt->fetchColumn() ?: 2);
$catStmt->execute(['suv']);
$suvCatId = (int)($catStmt->fetchColumn() ?: 3);

// Remove old legacy & extra vehicles so only the 6 active fleet vehicles remain
$legacySlugs = ['force-urbania', 'maharaja-tempo-traveller', 'tempo-traveller', '21-seater-force-traveller', '23-seater-force-traveller'];
$findLegacy = $pdo->prepare("SELECT id FROM vehicles WHERE slug = ? LIMIT 1");
foreach ($legacySlugs as $lSlug) {
    $findLegacy->execute([$lSlug]);
    $lid = $findLegacy->fetchColumn();
    if ($lid) {
        $pdo->prepare("DELETE FROM vehicle_images WHERE vehicle_id = ?")->execute([(int)$lid]);
        $pdo->prepare("DELETE FROM package_vehicles WHERE vehicle_id = ?")->execute([(int)$lid]);
        $pdo->prepare("DELETE FROM vehicles WHERE id = ?")->execute([(int)$lid]);
        echo "Removed legacy vehicle: {$lSlug}\n";
    }
}

// Active 7 fleet vehicles (Force Urbania Maharaja + Force Urbania 16+1 Original + 14+1, 17+1, 25+1 Tempo Travellers + Innova Crysta + Fortuner)
$vehiclesSpec = [
    [
        'slug'        => 'force-urbania-maharaja',
        'category_id' => $urbCatId,
        'name'        => 'Force Urbania Maharaja',
        'seats'       => 12,
        'luggage'     => '12-16 Suitcases + Wide Rear Boot',
        'short_desc'  => 'Luxury 1x1 captain-seat Force Urbania Maharaja (7 to 16 pax config) with quiet monocoque cabin, roof-mounted individual AC vents and USB ports.',
        'desc'        => '<p>The Force Urbania Maharaja steps up from standard SUVs and Tempo Travellers when your group wants lounge-style cabin space, quiet highway cruising, and individual reclining captain seats. Built on Force Motors\' modern monocoque platform powered by the 2,596 cc FM2.6CR diesel engine (114 bhp, 350 Nm torque), it climbs ghat roads smoothly while keeping noise and vibration low.</p><ul><li><strong>Flexible Seating (7 to 16 Guests):</strong> Wide 1x1 Maharaja pushback recliners with armrests, calf comfort and clear aisle walk-through.</li><li><strong>Safety &amp; Ride Quality:</strong> All-wheel disc brakes with ABS &amp; EBD, dual airbags, reverse parking assist, and independent front suspension.</li><li><strong>Cabin Comfort:</strong> High-capacity roof-mounted AC with individual louvers per seat, USB charging ports, warm LED ambient ceiling lighting, privacy curtains and Smart LED TV/music setup.</li></ul><p>Ideal for family holidays, Mahakaleshwar &amp; Omkareshwar pilgrimages, Jaipur/Udaipur heritage tours, weddings and corporate executive movement from Indore.</p>',
        'features'    => ['1x1 Maharaja Captain Seats', 'Roof AC + Individual Vents', 'Monocoque Quiet Cabin', 'ABS + EBD & 4-Wheel Disc', 'USB Charging at Seats', 'LED Ambient Cabin & TV'],
        'ideal_for'   => ['VIP Family Holidays', 'Pilgrimages (Ujjain / Rajasthan)', 'Weddings & Baraat Guests', 'Corporate Executive Tours'],
        'primary_img' => '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',
        'sort_order'  => 1,
        'meta_title'  => 'Force Urbania Maharaja Luxury Van on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire Force Urbania Maharaja (7 to 16 pax 1x1 VIP cabin) in Indore with monocoque ride, individual AC vents and experienced driver for Ujjain, Rajasthan and wedding tours.',
    ],
    [
        'slug'        => 'force-urbania-16-seater',
        'category_id' => $urbCatId,
        'name'        => 'Force Urbania 16+1',
        'seats'       => 16,
        'luggage'     => '16 Suitcases + Wide Rear & Overhead Storage',
        'short_desc'  => '16+1 Seater white Force Urbania with factory 2+1 reclining seats, monocoque quiet suspension, triple roof AC vents and ABS disc brakes.',
        'desc'        => '<p>Book our white <strong>Force Urbania 16+1 (16 Passengers + 1 Driver)</strong> featuring Force Motors\' factory-built wide-body monocoque cabin. Designed with comfortable 2+1 high-back reclining seats, sealed panoramic windows, individual reading lamps and USB charging ports at every row, it bridges premium comfort and full 16-guest capacity cleanly.</p><ul><li><strong>Engine &amp; Ride:</strong> 2,596 cc FM2.6CR common-rail diesel (114 bhp, 350 Nm torque) with independent front suspension for car-like highway stability.</li><li><strong>Safety:</strong> All-wheel disc brakes with ABS &amp; EBD, dual front airbags, 3-point ELR seatbelts and reverse parking camera/sensors.</li><li><strong>Cooling &amp; Storage:</strong> Roof-mounted triple-zone AC louvers, overhead luggage bays and dedicated rear boot space.</li></ul>',
        'features'    => ['16+1 Reclining Seats', 'Monocoque Quiet Cabin', 'Roof AC + Individual Vents', 'ABS + EBD & 4-Wheel Disc', 'USB Charging at Rows', 'Panoramic Sealed Glass'],
        'ideal_for'   => ['16-Guest Family Holidays', 'Corporate Executive Offsites', 'Airport Group Transfers', 'Rajasthan & MP Pilgrimages'],
        'primary_img' => '/assets/images/vehicles/urbania.png',
        'sort_order'  => 2,
        'meta_title'  => 'Force Urbania 16+1 Seater on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Rent white Force Urbania 16+1 Seater in Indore with factory 2+1 reclining seats, quiet monocoque cabin, individual AC vents and USB ports for outstation tours.',
    ],
    [
        'slug'        => '14-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '14+1 Seater Tempo Traveller',
        'seats'       => 14,
        'luggage'     => '14-16 Bags + Rooftop Carrier',
        'short_desc'  => '14+1 Seater AC Tempo Traveller with quilted pushback seats, USB ports, individual AC vents and music system.',
        'desc'        => '<p>Our 14+1 Seater Tempo Traveller works well for family yatras and group tours to Ujjain, Omkareshwar, Khatu Shyam Ji, Jaipur and Pachmarhi. Equipped with comfortable pushback seats, window curtains and spacious carrier storage.</p>',
        'features'    => ['14+1 Pushback Seats', 'Powerful Dual AC', 'USB Charging Ports', 'Individual AC Vents', 'Music System', 'Ample Luggage Space'],
        'ideal_for'   => ['Mahakaleshwar & Omkareshwar', 'Khatu Shyam & Jaipur', 'Family Tours', 'Pachmarhi Getaways'],
        'primary_img' => '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',
        'sort_order'  => 3,
        'meta_title'  => '14+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book OM Trip and Travels 14+1 Seater AC Tempo Traveller in Indore with pushback seats for Ujjain, Omkareshwar, Khatu Shyam Ji and Jaipur tours.',
    ],
    [
        'slug'        => '16-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '17+1 Seater Tempo Traveller',
        'seats'       => 17,
        'luggage'     => '17-19 Suitcases + Carrier',
        'short_desc'  => '17+1 Seater High-Roof Tempo Traveller with overhead luggage racks, reclining seats and individual AC cooling.',
        'desc'        => '<p>Ideal for mid-sized families, wedding guest transfers, and group tours of up to 17 passengers heading to Mathura, Agra, Statue of Unity, Bhedaghat or Rajasthan. Overhead storage racks keep aisle clutter-free on long highways.</p>',
        'features'    => ['17+1 Reclining Seats', 'High-Roof Cabin', 'Individual AC Vents', 'Overhead Storage', 'Premium Audio System', 'GPS Tracked'],
        'ideal_for'   => ['Group Tours', 'Mathura & Agra Circuit', 'Wedding Guest Transfers', 'Corporate Offsites'],
        'primary_img' => '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',
        'sort_order'  => 4,
        'meta_title'  => '17+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire 17+1 Seater AC Tempo Traveller in Indore for group tours, college trips, weddings and all-India highway travel.',
    ],
    [
        'slug'        => '25-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '25+1 Seater Tempo Traveller',
        'seats'       => 25,
        'luggage'     => '25+ Suitcases + Separate Luggage Boot',
        'short_desc'  => '25+1 Seater AC Tempo Traveller Coach built for big family groups, wedding baraats, college tours and long yatras.',
        'desc'        => '<p>Take up to 25 passengers together in one spacious AC coach without booking multiple cars. Comes with comfortable pushback seating, wooden-finish flooring, overhead bays and rooftop luggage space for multi-day trips across India.</p>',
        'features'    => ['25+1 Coach Seating', 'High-Capacity AC', 'Overhead Luggage Racks', 'Wooden Finish Flooring', 'Music & Mic System', 'Long-Route Suspension'],
        'ideal_for'   => ['Large Wedding Baraat', 'Corporate Group Tours', 'College Excursions', 'Long All-India Yatras'],
        'primary_img' => '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',
        'sort_order'  => 5,
        'meta_title'  => '25+1 Seater Tempo Traveller & Mini Bus on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book 25+1 Seater AC Tempo Traveller coach in Indore for weddings, corporate outings, pilgrimages and long group tours.',
    ],
    [
        'slug'        => 'innova-crysta',
        'category_id' => $suvCatId,
        'name'        => 'Innova Crysta',
        'seats'       => 7,
        'luggage'     => '5-6 Large Bags',
        'short_desc'  => 'White Toyota Innova Crysta 7/8 seater with beige leather captain seats and dual-zone AC for family or corporate travel.',
        'desc'        => '<p>Our white Toyota Innova Crysta is a dependable choice for Indore airport pickups, corporate guests and family highway drives to Ujjain, Bhopal, Pachmarhi or Rajasthan.</p>',
        'features'    => ['7 / 8 Seats', 'Dual-Zone AC', 'Captain Seats', 'Touchscreen Infotainment', 'GPS Tracked'],
        'ideal_for'   => ['Family Travel', 'Outstation Trips', 'Business Travel', 'Airport Taxi'],
        'primary_img' => '/assets/images/vehicles/innova-crysta.png',
        'sort_order'  => 6,
        'meta_title'  => 'Toyota Innova Crysta on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book white Toyota Innova Crysta with captain seats in Indore for airport pickups, Ujjain darshan, corporate travel and family trips.',
    ],
    [
        'slug'        => 'toyota-fortuner',
        'category_id' => $suvCatId,
        'name'        => 'Toyota Fortuner',
        'seats'       => 7,
        'luggage'     => '5 Suitcases',
        'short_desc'  => 'White Toyota Fortuner 7 seater luxury SUV for VIP arrivals, groom/wedding entries and outstation executive travel.',
        'desc'        => '<p>Arrive comfortably in our pristine white Toyota Fortuner featuring tan leather upholstery, ventilated seats, strong climate control and confident road presence for weddings and VIP tours.</p>',
        'features'    => ['7 Seats', 'Dual-Zone Climate Control', 'Tan Leather Interior', '4WD Capability', 'Premium Infotainment'],
        'ideal_for'   => ['VIP Travel', 'Weddings', 'Corporate & Long Tours', 'Airport VIP'],
        'primary_img' => '/assets/images/vehicles/fortuner.png',
        'sort_order'  => 7,
        'meta_title'  => 'Toyota Fortuner Luxury SUV Rental in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire white Toyota Fortuner SUV in Indore for weddings, VIP guests, corporate executives and outstation road trips.',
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
        echo "Inserted vehicle: {$v['name']} ({$v['slug']})\n";
    }
}

// Rebuild vehicle_images cleanly for all 5 active vehicles
$pdo->exec("DELETE FROM vehicle_images");
$insImg = $pdo->prepare("INSERT INTO vehicle_images (vehicle_id, image_path, alt_text, sort_order, is_primary) VALUES (?, ?, ?, ?, ?)");

$galleryMap = [
    'force-urbania-maharaja' => [
        ['/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',     'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain', 1],
        ['/assets/images/fleet/urbania-maharaja/jaipur-sunset-urbania-by-hawa-mahal.jpg',          'Force Urbania Maharaja at Hawa Mahal Jaipur', 2],
        ['/assets/images/fleet/urbania-maharaja/sunset-urbania-by-udaipur-lake.jpg',               'Force Urbania Maharaja by Udaipur Lake Pichola', 3],
        ['/assets/images/fleet/urbania-maharaja/omkareshwar-sunset-urbania-van.jpg',               'Force Urbania Maharaja at Omkareshwar Narmada Ghat', 4],
        ['/assets/images/fleet/urbania-maharaja/urbania-van-at-sanchi-stupa.jpg',                  'Force Urbania Maharaja at Sanchi Stupa', 5],
        ['/assets/images/fleet/urbania-maharaja/luxury-urbania-maharaja-van-interior.jpg',         'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', 6],
        ['/assets/images/fleet/urbania-maharaja/luxury-minibus-interior-with-om-branding.jpg',     'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', 7],
        ['/assets/images/fleet/urbania-maharaja/luxury-van-interior-with-travel-signage.jpg',      'Force Urbania Maharaja Overhead Storage and Individual AC Vents', 8],
    ],
    'force-urbania-16-seater' => [
        ['/assets/images/vehicles/urbania.png',           'Force Urbania 16+1 White Studio Exterior', 1],
        ['/assets/images/vehicles/urbania-scenic.png',    'Force Urbania 16+1 Long Wheelbase Side Profile', 2],
        ['/assets/images/vehicles/urbania-interior.png',  'Force Urbania 16+1 Factory 2+1 Cabin Interior', 3],
        ['/assets/images/vehicles/urbania-seats.png',     'Force Urbania 16+1 Reclining Passenger Seats', 4],
        ['/assets/images/vehicles/urbania-dashboard.png', 'Force Urbania 16+1 Cockpit & Force Dashboard', 5],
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
        ['/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',              '17+1 Seater Tempo Traveller at Buland Darwaza', 1],
        ['/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg',            '17+1 Seater Tempo Traveller Dhuandhar Waterfall Tour', 2],
        ['/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg',                   '17+1 Seater Tempo Traveller Mathura Vrindavan Yatra', 3],
        ['/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg',         '17+1 Seater Tempo Traveller Statue of Unity Tour', 4],
        ['/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg',                 'OM Trip and Travels 17+1 Branded Luxury Cabin Interior', 5],
        ['/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg',   '17+1 Seater Spacious Aisle & Luggage Racks Interior', 6],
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
echo "Inserted {$totalInserted} vehicle_images rows across " . count($galleryMap) . " vehicles.\n";

// Add Urbania Maharaja gallery items cleanly without wiping existing valid entries
$pdo->exec("DELETE FROM gallery_items WHERE image_path LIKE '%/tempo-traveller%' OR image_path LIKE '%/maharaja-tempo%' OR image_path LIKE '%/vehicles/urbania%' OR image_path LIKE '%/urbania-maharaja/%'");
$chkGal = $pdo->prepare("SELECT id FROM gallery_items WHERE image_path = ? LIMIT 1");
$insGal = $pdo->prepare("INSERT INTO gallery_items (title, image_path, alt_text, category, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
$gSort = 5;
foreach ($galleryMap['force-urbania-maharaja'] as [$gPath, $gAlt, $_]) {
    $chkGal->execute([$gPath]);
    if (!$chkGal->fetchColumn()) {
        $insGal->execute([$gAlt, $gPath, $gAlt, 'Urbania Maharaja', $gSort++]);
    }
}
// Sync FAQs cleanly for the 6-vehicle fleet + '/' alternate phone format
$pdo->prepare("UPDATE faqs SET answer = ? WHERE id = 1")
    ->execute(['Call +91 99269 00522 / +91 98262 58844 or message us on WhatsApp with your trip dates, route, passenger count and luggage details. No online card payment is needed to hold your booking.']);
$pdo->prepare("UPDATE faqs SET answer = ? WHERE id = 2")
    ->execute(['Yes. Every Force Urbania Maharaja, Force Urbania 16+1, Tempo Traveller (14+1, 17+1, 25+1), Innova Crysta and Fortuner in our fleet comes with working front and rear AC.']);
$pdo->exec("DELETE FROM faqs WHERE question LIKE 'Why do 15, 17, 21, 23%'");

$luggageFaqQ = 'Should we choose a vehicle based only on passenger headcount?';
$luggageFaqA = 'No — always factor luggage alongside passengers. For example, 7 guests with small backpacks fit comfortably in an Innova Crysta, whereas 7 guests carrying large suitcases travel better in a Force Urbania Maharaja. Similarly, 10–14 guests with moderate bags suit the 14+1 Tempo Traveller, while 16 guests with luggage fit comfortably in our Force Urbania 16+1, 17+1 or 25+1 Seater Tempo Traveller.';
$chkFaq = $pdo->prepare("SELECT id FROM faqs WHERE question = ? LIMIT 1");
$chkFaq->execute([$luggageFaqQ]);
$fid = $chkFaq->fetchColumn();
if ($fid) {
    $pdo->prepare("UPDATE faqs SET answer = ?, category = 'Fleet', sort_order = 5, is_active = 1 WHERE id = ?")->execute([$luggageFaqA, (int)$fid]);
} else {
    $pdo->prepare("INSERT INTO faqs (question, answer, category, sort_order, is_active) VALUES (?, ?, 'Fleet', 5, 1)")->execute([$luggageFaqQ, $luggageFaqA]);
}

echo "Synced Urbania category, 6 fleet vehicles, Force Urbania Maharaja (8 photos), gallery and FAQs.\n";
