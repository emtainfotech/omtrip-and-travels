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

// Remove old legacy vehicles (classic Force Urbania, Maharaja Tempo Traveller, classic 12/17 Tempo Traveller)
$legacySlugs = ['force-urbania', 'maharaja-tempo-traveller', 'tempo-traveller'];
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

// Active 8 fleet vehicles aligned with OM Trip and Travels Vehicle Selection Guide
$vehiclesSpec = [
    [
        'slug'        => 'force-urbania-maharaja',
        'category_id' => $urbCatId,
        'name'        => 'Force Urbania Maharaja',
        'seats'       => 12,
        'luggage'     => '12-16 Suitcases + Wide Rear Boot',
        'short_desc'  => 'Premium luxury van with 1x1 reclining captain seats (7 to 16 pax config), quiet monocoque cabin, roof-mounted AC vents and USB ports.',
        'desc'        => '<p>The <strong>Force Urbania Maharaja</strong> is the step up from an SUV or MPV when your priority is space, quiet highway cruising, and group comfort. Built on Force Motors\' modern monocoque platform powered by the 2,596 cc FM2.6CR diesel engine (114 bhp, 350 Nm torque), it handles outstation routes and ghat climbs smoothly.</p><ul><li><strong>Best Suited For (7 to 16 Guests):</strong> Vehicle-specific 1x1 Maharaja pushback captain configurations ideal when you want everyone travelling together rather than using two cars.</li><li><strong>Safety &amp; Ride Quality:</strong> All-wheel disc brakes with ABS &amp; EBD, dual airbags, reverse parking assist and independent front suspension.</li><li><strong>Cabin Comfort &amp; Luggage:</strong> High-capacity roof-mounted AC with individual louvers per seat, USB charging ports, warm LED ambient ceiling lighting and spacious rear luggage storage.</li></ul><p>Recommended for family holidays, Ujjain &amp; Omkareshwar pilgrimages, Jaipur/Udaipur heritage tours, weddings and corporate executive movement.</p>',
        'features'    => ['1x1 Maharaja Captain Seats', 'Roof AC + Individual Vents', 'Monocoque Quiet Cabin', 'ABS + EBD & 4-Wheel Disc', 'USB Charging at Seats', 'LED Ambient Cabin & TV'],
        'ideal_for'   => ['Larger Family Groups (7-16)', 'Pilgrimages (Ujjain / Rajasthan)', 'Weddings & VIP Guests', 'Corporate Executive Tours'],
        'primary_img' => '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',
        'sort_order'  => 1,
        'meta_title'  => 'Force Urbania Maharaja Luxury Van on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire Force Urbania Maharaja (7 to 16 pax 1x1 VIP cabin) in Indore with monocoque ride, individual AC vents and experienced driver for Ujjain, Rajasthan and wedding tours.',
    ],
    [
        'slug'        => '14-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '15 Seater Force Traveller',
        'seats'       => 14,
        'luggage'     => '14-16 Bags + Rooftop Carrier',
        'short_desc'  => '14+1 Configuration (14 Passengers + 1 Driver). Practical group Traveller with quilted pushback seats, USB ports and carrier space for 10-14 guests.',
        'desc'        => '<p>The <strong>15 Seater Force Traveller (14+1 configuration — 14 Passengers + 1 Driver)</strong> is a practical choice when your group of 10–14 travellers is too large for an Innova Crysta but does not require a bigger coach.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 10–14 passengers with small to moderate bags.</li><li><strong>Luggage Note:</strong> Comfortable for 10 passengers with small bags; if carrying 10+ large suitcases, consider upgrading to the 17 Seater or Force Urbania Maharaja for extra room.</li><li><strong>Cabin Features:</strong> Quilted pushback seats, powerful dual AC with individual vents, USB charging and rooftop luggage carrier.</li></ul>',
        'features'    => ['14+1 Passenger Config', 'Powerful Dual AC', 'USB Charging Ports', 'Individual AC Vents', 'Music System', 'Rooftop Luggage Carrier'],
        'ideal_for'   => ['10-14 Guests Family Holidays', 'Mahakaleshwar & Omkareshwar', 'Khatu Shyam & Jaipur', 'Airport Group Transfers'],
        'primary_img' => '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',
        'sort_order'  => 2,
        'meta_title'  => '15 Seater Force Traveller (14+1) on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book 15 Seater Force Traveller (14 Passengers + 1 Driver) in Indore with pushback seats and AC for Ujjain, Omkareshwar, Khatu Shyam Ji and family tours.',
    ],
    [
        'slug'        => '16-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '17 Seater Force Traveller',
        'seats'       => 16,
        'luggage'     => '16-18 Suitcases + Overhead Racks & Carrier',
        'short_desc'  => '16+1 Configuration (16 Passengers + 1 Driver). High-roof AC Traveller for weddings, pilgrimages and larger family groups of 14-16 guests.',
        'desc'        => '<p>The <strong>17 Seater Force Traveller (16+1 configuration — 16 Passengers + 1 Driver)</strong> offers extra seating and overhead storage for groups of 14–16 guests who need more space than a 15 Seater.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 14–16 passengers for family functions, weddings and religious yatras.</li><li><strong>Luggage &amp; Cabin:</strong> High-roof cabin with overhead luggage racks keeps the aisle clutter-free alongside rooftop carrier space.</li><li><strong>Outstation Ready:</strong> Reclining seats, individual AC louvers, music system and All-India tourist permit.</li></ul>',
        'features'    => ['16+1 Passenger Config', 'High-Roof Cabin', 'Individual AC Vents', 'Overhead Luggage Racks', 'Premium Audio System', 'GPS Tracked'],
        'ideal_for'   => ['14-16 Guests Group Tours', 'Weddings & Family Functions', 'Pilgrimage Yatras', 'Mathura & Agra Circuit'],
        'primary_img' => '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',
        'sort_order'  => 3,
        'meta_title'  => '17 Seater Force Traveller (16+1) on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire 17 Seater Force Traveller (16 Passengers + 1 Driver) in Indore for weddings, pilgrimages, college trips and outstation highway travel.',
    ],
    [
        'slug'        => '21-seater-force-traveller',
        'category_id' => $ttCatId,
        'name'        => '21 Seater Force Traveller',
        'seats'       => 20,
        'luggage'     => '20 Suitcases + Overhead Racks & Carrier',
        'short_desc'  => '20+1 Configuration (20 Passengers + 1 Driver). Designed for 17-20 guests travelling together on multi-day religious tours, weddings or corporate trips.',
        'desc'        => '<p>The <strong>21 Seater Force Traveller (20+1 configuration — 20 Passengers + 1 Driver)</strong> keeps larger families, corporate teams and yatra groups of 17–20 travellers in one vehicle instead of splitting across multiple cars.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 17–20 passengers with moderate luggage on multi-day highway trips.</li><li><strong>Comfort &amp; Storage:</strong> Pushback reclining seats, roof-mounted AC, overhead interior racks and rooftop luggage carrier. If carrying heavy luggage for 20 guests, talk to us for extra luggage planning or upgrading to the 23/26 Seater.</li></ul>',
        'features'    => ['20+1 Passenger Config', 'High-Roof Wide Body', 'Roof-Mounted AC', 'Pushback Seats', 'Overhead Storage Racks', 'All-India Tourist Permit'],
        'ideal_for'   => ['17-20 Guests Large Families', 'Corporate Group Tours', 'Multi-Day Religious Tours', 'Wedding Guest Movement'],
        'primary_img' => '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',
        'sort_order'  => 4,
        'meta_title'  => '21 Seater Force Traveller (20+1) on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book 21 Seater Force Traveller (20 Passengers + 1 Driver) in Indore for large family holidays, corporate groups and religious tours.',
    ],
    [
        'slug'        => '23-seater-force-traveller',
        'category_id' => $ttCatId,
        'name'        => '23 Seater Force Traveller',
        'seats'       => 22,
        'luggage'     => '22 Suitcases + Overhead Bays & Carrier',
        'short_desc'  => '22+1 Configuration (22 Passengers + 1 Driver). Spacious group coach for 20-22 guests heading to weddings, sangat yatras and outstation tours.',
        'desc'        => '<p>The <strong>23 Seater Force Traveller (22+1 configuration — 22 Passengers + 1 Driver)</strong> gives families, wedding baraats and religious groups the convenience of staying together across long routes.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 20–22 passengers with comfortable legroom and luggage flexibility.</li><li><strong>Coach Features:</strong> High-capacity AC cooling, cushioned pushback seating, mic &amp; music system, wide centre aisle and carrier storage.</li></ul>',
        'features'    => ['22+1 Passenger Config', 'High-Capacity AC', 'Pushback Reclining Seats', 'Overhead Luggage Racks', 'Music & Mic System', 'Long-Route Suspension'],
        'ideal_for'   => ['20-22 Guests Group Tours', 'Weddings & Baraat Transfer', 'Pilgrimage & Sangat Yatras', 'Avoid Multiple Vehicles'],
        'primary_img' => '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',
        'sort_order'  => 5,
        'meta_title'  => '23 Seater Force Traveller (22+1) on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire 23 Seater Force Traveller (22 Passengers + 1 Driver) in Indore for weddings, sangat tours, pilgrimages and large group road trips.',
    ],
    [
        'slug'        => '25-seater-tempo-traveller',
        'category_id' => $ttCatId,
        'name'        => '26 Seater Force Traveller',
        'seats'       => 25,
        'luggage'     => '25+ Suitcases + Separate Luggage Boot',
        'short_desc'  => '25+1 Configuration (25 Passengers + 1 Driver). Largest mini-bus style Traveller for 23-25 guests, wedding baraats, sangat and organised tours.',
        'desc'        => '<p>The <strong>26 Seater Force Traveller (25+1 configuration — 25 Passengers + 1 Driver)</strong> is our largest Traveller option, built for moving 23–25 guests together in one spacious AC coach.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 23–25 passengers on large family trips, wedding baraats, sangat journeys and organised outstation tours.</li><li><strong>Amenities:</strong> Pushback seats, wooden-finish flooring, overhead luggage bays, rear boot/rooftop carrier and mic &amp; audio system.</li></ul>',
        'features'    => ['25+1 Coach Config', 'High-Capacity AC', 'Overhead Luggage Racks', 'Wooden Finish Flooring', 'Music & Mic System', 'Long-Route Suspension'],
        'ideal_for'   => ['23-25 Guests Large Groups', 'Large Wedding Baraat', 'Sangat & Organised Yatras', 'Corporate & College Tours'],
        'primary_img' => '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',
        'sort_order'  => 6,
        'meta_title'  => '26 Seater Force Traveller (25+1) & Mini Bus on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book 26 Seater Force Traveller (25 Passengers + 1 Driver) AC coach in Indore for weddings, sangat tours, pilgrimages and large group travel.',
    ],
    [
        'slug'        => 'innova-crysta',
        'category_id' => $suvCatId,
        'name'        => 'Toyota Innova Crysta',
        'seats'       => 7,
        'luggage'     => '4-6 Large Suitcases (Boot + Fold Option)',
        'short_desc'  => '7+1 Configuration* (7 Passengers + 1 Driver, variant confirmed on booking). Versatile premium MPV for 4-7 guests, airport pickups & family road trips.',
        'desc'        => '<p>The <strong>Toyota Innova Crysta</strong> is the most versatile MPV in our fleet, offering better passenger and luggage flexibility than a typical SUV while staying easy to manoeuvre in city and highway traffic.</p><ul><li><strong>Seating Note (*Variant Dependent):</strong> Configured up to <strong>7 Passengers + 1 Driver</strong> depending on captain or bench seat variant — exact layout is confirmed when you book.</li><li><strong>Luggage Guidance:</strong> Great for 4–6 passengers with family suitcases, or up to 7 passengers with small bags. If 7 guests are travelling with large suitcases, consider Force Urbania Maharaja for extra comfort.</li></ul>',
        'features'    => ['7+1 Pax Config (Variant*)', 'Dual-Zone AC', 'Captain / Bench Options', 'Touchscreen Infotainment', 'GPS Tracked'],
        'ideal_for'   => ['4-7 Guests Family Travel', 'Indore Airport Transfers', 'Long-Distance Outstation', 'Corporate Guests'],
        'primary_img' => '/assets/images/vehicles/innova-crysta.png',
        'sort_order'  => 7,
        'meta_title'  => 'Toyota Innova Crysta (7+1) on Rent in Indore | OM Trip and Travels',
        'meta_desc'   => 'Book white Toyota Innova Crysta in Indore (up to 7 passengers + driver) for airport pickups, Ujjain darshan, corporate travel and family tours.',
    ],
    [
        'slug'        => 'toyota-fortuner',
        'category_id' => $suvCatId,
        'name'        => 'Toyota Fortuner',
        'seats'       => 6,
        'luggage'     => '4-5 Medium Suitcases',
        'short_desc'  => 'Up to 6 Passengers + 1 Driver (6+1). Best for 1-4 guests (up to 6 pax) wanting flagship SUV comfort, VIP arrivals and executive travel.',
        'desc'        => '<p>The <strong>Toyota Fortuner</strong> is our flagship luxury SUV choice, ideal for <strong>1–4 passengers (up to 6+1 max)</strong> seeking premium comfort, executive presence and confident highway/ghat capability.</p><ul><li><strong>Choose Fortuner When:</strong> You have a small group with moderate luggage and prefer a commanding SUV for business trips, weddings or VIP transfers. (For 4–7 guests carrying heavy family luggage, Innova Crysta or Urbania gives more boot space.)</li></ul>',
        'features'    => ['Up to 6+1 Pax Config', 'Dual-Zone Climate Control', 'Tan Leather Interior', 'Flagship SUV Ride', 'Premium Infotainment'],
        'ideal_for'   => ['1-6 Guests VIP Travel', 'Weddings & Executive', 'Business & Long Drives', 'Airport VIP Pickups'],
        'primary_img' => '/assets/images/vehicles/fortuner.png',
        'sort_order'  => 8,
        'meta_title'  => 'Toyota Fortuner Luxury SUV Rental in Indore | OM Trip and Travels',
        'meta_desc'   => 'Hire white Toyota Fortuner SUV in Indore (up to 6 passengers + driver) for weddings, VIP guests, corporate executives and outstation road trips.',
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

// Rebuild vehicle_images cleanly for all 8 active vehicles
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
    '14-seater-tempo-traveller' => [
        ['/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',      '15 Seater Force Traveller (14+1) at Mahakaleshwar Temple Ujjain', 1],
        ['/assets/images/fleet/14-seater/omkareshwar-sunset-traveller-advertisement.jpg', '15 Seater Force Traveller (14+1) Omkareshwar Sunset Tour', 2],
        ['/assets/images/fleet/14-seater/khatushyam-ji-temple-journey.jpg',              '15 Seater Force Traveller (14+1) Khatu Shyam Ji Temple Journey', 3],
        ['/assets/images/fleet/14-seater/jaipur-traveller-at-amber-fort.jpg',            '15 Seater Force Traveller (14+1) at Amber Fort Jaipur', 4],
        ['/assets/images/fleet/14-seater/maheshwar-sunset-journey-by-traveller.jpg',     '15 Seater Force Traveller (14+1) Maheshwar Narmada Ghat', 5],
        ['/assets/images/fleet/14-seater/panchmarhi-getaway-with-om-traveller.jpg',      '15 Seater Force Traveller (14+1) Pachmarhi Hills Getaway', 6],
        ['/assets/images/fleet/14-seater/ayodhya-temple-tour-traveller-van.jpg',         '15 Seater Force Traveller (14+1) Ayodhya Temple Tour', 7],
        ['/assets/images/fleet/14-seater/premium-14-1-tempo-traveller-interior.jpg',     '15 Seater Force Traveller (14+1) Quilted Cabin Interior', 8],
        ['/assets/images/fleet/14-seater/beige-luxury-minibus-interior.jpg',             '15 Seater Force Traveller (14+1) Beige Reclining Cabin', 9],
        ['/assets/images/fleet/14-seater/luxury-minibus-cabin-interior.jpg',             '15 Seater Force Traveller (14+1) AC & LED Lighting Interior', 10],
    ],
    '16-seater-tempo-traveller' => [
        ['/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',              '17 Seater Force Traveller (16+1) at Buland Darwaza', 1],
        ['/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg',            '17 Seater Force Traveller (16+1) Dhuandhar Waterfall Tour', 2],
        ['/assets/images/fleet/16-seater/mathura-temple-journey-by-van.jpg',                   '17 Seater Force Traveller (16+1) Mathura Vrindavan Yatra', 3],
        ['/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg',         '17 Seater Force Traveller (16+1) Statue of Unity Tour', 4],
        ['/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg',                 '17 Seater Force Traveller (16+1) Luxury Cabin Interior', 5],
        ['/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg',   '17 Seater Force Traveller (16+1) Spacious Aisle & Luggage Racks', 6],
    ],
    '21-seater-force-traveller' => [
        ['/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',         '21 Seater Force Traveller (20+1) Mount Abu Lakeside Tour', 1],
        ['/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg',         '21 Seater Force Traveller (20+1) Outstation Highway Tour', 2],
        ['/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg',               '21 Seater Force Traveller (20+1) Hill Station Group Tour', 3],
        ['/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg',               '21 Seater Force Traveller (20+1) Pushback Seating Cabin', 4],
        ['/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg',                 '21 Seater Force Traveller (20+1) OM Trip and Travels Interior', 5],
        ['/assets/images/vehicles/tempo-traveller.png',                                        '21 Seater Force Traveller White Exterior Profile', 6],
    ],
    '23-seater-force-traveller' => [
        ['/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',         '23 Seater Force Traveller (22+1) Pilgrimage Group Coach', 1],
        ['/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg',          '23 Seater Force Traveller (22+1) Outstation Family Tour', 2],
        ['/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg',            '23 Seater Force Traveller (22+1) Heritage Excursion', 3],
        ['/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg',   '23 Seater Force Traveller (22+1) Wide Aisle AC Cabin', 4],
        ['/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg',   '23 Seater Force Traveller (22+1) Overhead Racks & Pushback Seats', 5],
        ['/assets/images/vehicles/tempo-traveller-interior.png',                               '23 Seater Force Traveller Passenger Cabin View', 6],
    ],
    '25-seater-tempo-traveller' => [
        ['/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',               '26 Seater Force Traveller (25+1) Ladakh Highway Tour', 1],
        ['/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',         '26 Seater Force Traveller (25+1) Vaishno Devi Yatra', 2],
        ['/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',         '26 Seater Force Traveller (25+1) Mount Abu Tour', 3],
        ['/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg',               '26 Seater Force Traveller (25+1) Nainital Lake Tour', 4],
        ['/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg',          '26 Seater Force Traveller (25+1) Kerala Tour', 5],
        ['/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg',   '26 Seater Force Traveller (25+1) Luxury Coach Interior', 6],
        ['/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg',               '26 Seater Force Traveller (25+1) Branded Pushback Seating', 7],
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

// Sync FAQs: update #1 with Alt No using '/', update #2 with all 8 models, and add Vehicle Selection & Luggage Guide FAQs
$pdo->prepare("UPDATE faqs SET answer = ? WHERE id = 1")
    ->execute(['Call +91 99269 00522 / +91 98262 58844 or message us on WhatsApp with your trip dates, route, passenger count and luggage details. No online card payment is needed to hold your booking.']);
$pdo->prepare("UPDATE faqs SET answer = ? WHERE id = 2")
    ->execute(['Yes. Every Force Urbania Maharaja, Force Traveller (14+1, 16+1, 20+1, 22+1, 25+1), Toyota Innova Crysta and Toyota Fortuner in our fleet comes with working front and rear AC.']);

$extraFaqs = [
    [
        'Why do 15, 17, 21, 23 and 26 Seater Force Travellers mention 14+1, 16+1, 20+1, 22+1 and 25+1?',
        'Commercial Traveller names include the driver seat, while the passenger configuration shows actual guest seats + 1 driver: 15 Seater (14+1), 17 Seater (16+1), 21 Seater (20+1), 23 Seater (22+1) and 26 Seater (25+1). Innova Crysta offers up to 7+1 depending on variant, and Toyota Fortuner seats up to 6+1.',
        'Fleet',
        5,
    ],
    [
        'Should we choose a vehicle based only on passenger headcount?',
        'No — always factor luggage alongside passengers. For example, 7 guests with small backpacks fit comfortably in a Toyota Innova Crysta, whereas 7 guests carrying large suitcases travel better in a Force Urbania Maharaja. Similarly, 10 guests with small bags fit a 15 Seater (14+1), while heavy suitcases suit a larger Traveller or Urbania.',
        'Fleet',
        6,
    ],
];
$chkFaq = $pdo->prepare("SELECT id FROM faqs WHERE question = ? LIMIT 1");
$insFaq = $pdo->prepare("INSERT INTO faqs (question, answer, category, sort_order, is_active) VALUES (?, ?, ?, ?, 1)");
$updFaq = $pdo->prepare("UPDATE faqs SET answer = ?, category = ?, sort_order = ?, is_active = 1 WHERE id = ?");
foreach ($extraFaqs as [$q, $a, $cat, $ord]) {
    $chkFaq->execute([$q]);
    $fid = $chkFaq->fetchColumn();
    if ($fid) {
        $updFaq->execute([$a, $cat, $ord, (int)$fid]);
    } else {
        $insFaq->execute([$q, $a, $cat, $ord]);
    }
}

echo "Synced 8 fleet vehicles, Urbania Maharaja gallery and updated FAQs.\n";
