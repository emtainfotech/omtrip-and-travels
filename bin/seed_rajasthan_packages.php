<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

use App\Core\Database;

$db = Database::getInstance()->getPdo();
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$rajasthanPackages = [
    [
        'name' => 'Indore to Khatu Shyam Ji & Salasar Balaji Darshan',
        'slug' => 'indore-to-khatu-shyam-ji',
        'short_description' => 'Divine pilgrimage from Indore to Khatu Shyam Ji Temple (Sikar) & Salasar Balaji Dham in Rajasthan with luxury AC Force Urbania & Tempo Traveller.',
        'description' => '<p>Embark on a deeply spiritual yatra from Indore to <strong>Shri Khatu Shyam Ji Mandir</strong> in Sikar, Rajasthan, along with darshan at <strong>Salasar Balaji Temple</strong> and optional sightseeing in Jaipur.</p><p>Located in the Shekhawati region of Rajasthan, Khatu Shyam Ji (Barbarik) attracts lakhs of devotees every month. Our experienced highway drivers and pushback-seat AC Force Urbania, Maharaja Tempo Traveller, and Innova Crysta ensure a peaceful and comfortable family or group journey.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Jaipur / Khatu Shyam Ji</strong><br><span class="text-muted">Evening/Night or early morning departure from Indore via Kota–Jaipur highway. En-route rest stops at clean highway restaurants. Arrive near Khatu Shyam Ji / Ringas and check in.</span></div>
            <div class="mb-3"><strong>Day 2: Khatu Shyam Ji &amp; Salasar Balaji Darshan</strong><br><span class="text-muted">Morning holy darshan at Shri Khatu Shyam Ji Temple &amp; Shyam Kund. Later proceed to Salasar Balaji Dham (approx. 105 km) for Hanuman ji darshan. Night stay or drive towards Jaipur.</span></div>
            <div class="mb-0"><strong>Day 3: Jaipur Sightseeing &amp; Return to Indore</strong><br><span class="text-muted">Optional visit to Birla Mandir / Moti Dungri Ganesh Ji or Hawa Mahal in Jaipur before departing smoothly back to Indore.</span></div>
        ',
        'inclusions' => "AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nState Border Tax (MP & Rajasthan)\nDriver Allowance & Parking",
        'exclusions' => "Hotel Accommodation\nVIP Darshan Passes\nFood, Meals & Personal Expenses",
        'duration_days' => 3,
        'duration_nights' => 2,
        'route' => 'Indore → Jaipur → Khatu Shyam Ji → Salasar Balaji → Indore',
        'origin' => 'Indore',
        'destination' => 'Khatu Shyam Ji, Rajasthan',
        'starting_price' => null,
        'price_note' => 'On Request — Best Group Rates',
        'primary_image' => '/assets/images/packages/khatu-shyam.jpg',
        'is_featured' => 0,
        'sort_order' => 8,
        'meta_title' => 'Indore to Khatu Shyam Ji & Salasar Balaji Tour Package | OM Trip and Travels',
        'meta_description' => 'Book Tempo Traveller, Force Urbania, or Innova Crysta from Indore to Khatu Shyam Ji and Salasar Balaji Darshan in Rajasthan. Safe 24x7 group pilgrimage transport.',
    ],
    [
        'name' => 'Indore to Sanwaliya Seth Mandir & Chittorgarh Darshan',
        'slug' => 'indore-to-sanwaliya-seth',
        'short_description' => 'Popular weekend darshan trip from Indore to Shri Sanwaliya Seth Ji Temple (Mandaphia) & historic Chittorgarh Fort in Rajasthan.',
        'description' => '<p>Visit the famous <strong>Shri Sanwaliya Seth Mandir</strong> in Mandaphia (Chittorgarh district, Rajasthan) — revered across Malwa and Mewar by devotees and business families alike — combined with the majestic <strong>Chittorgarh Fort</strong>.</p><p>Just ~290 km from Indore via Ratlam and Neemuch, this route is ideal for a 1-day express darshan or a relaxed 2-day family pilgrimage trip.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Neemuch &rarr; Sanwaliya Seth Mandir</strong><br><span class="text-muted">Early morning pickup from Indore (5:00 AM). Smooth highway drive via Ratlam, Mandsaur, and Neemuch. Reach Mandaphia for Shri Sanwaliya Seth Ji Darshan &amp; Aarti.</span></div>
            <div class="mb-0"><strong>Day 2: Chittorgarh Fort &amp; Return to Indore</strong><br><span class="text-muted">Visit the UNESCO World Heritage Chittorgarh Fort (Vijay Stambh, Rana Kumbha Palace, Padmini Palace &amp; Meera Mandir) before returning comfortably to Indore by evening.</span></div>
        ',
        'inclusions' => "AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking",
        'exclusions' => "Hotel Stay & Meals\nFort Entry Tickets\nTemple Offerings",
        'duration_days' => 2,
        'duration_nights' => 1,
        'route' => 'Indore → Neemuch → Sanwaliya Seth → Chittorgarh → Indore',
        'origin' => 'Indore',
        'destination' => 'Sanwaliya Seth & Chittorgarh',
        'starting_price' => null,
        'price_note' => 'On Request — 1 & 2 Day Options',
        'primary_image' => '/assets/images/packages/sanwaliya-seth.jpg',
        'is_featured' => 0,
        'sort_order' => 9,
        'meta_title' => 'Indore to Sanwaliya Seth Mandir & Chittorgarh Tour | OM Trip and Travels',
        'meta_description' => 'Hire Urbania, Tempo Traveller or SUV from Indore to Sanwaliya Seth Mandir Mandaphia and Chittorgarh Fort. Affordable pilgrimage taxi packages.',
    ],
    [
        'name' => 'Chittorgarh Fort, Nathdwara & Udaipur Heritage Tour',
        'slug' => 'indore-to-chittorgarh-udaipur',
        'short_description' => 'Explore the grand UNESCO Chittorgarh Fort, Shrinathji Temple Nathdwara, and romantic Lake City Udaipur from Indore.',
        'description' => '<p>Experience the pride of Mewar with our <strong>Chittorgarh Fort &amp; Udaipur Royal Tour</strong> from Indore. Walk through India\'s largest hilltop fortress at Chittorgarh, seek blessings at Shrinathji Temple in Nathdwara, and enjoy sunset views over Lake Pichola in Udaipur.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Chittorgarh Fort &rarr; Udaipur</strong><br><span class="text-muted">Morning departure from Indore. Explore Chittorgarh Fort including Vijay Stambh, Kirti Stambh, Gaumukh Reservoir, and Padmini Palace. Continue to Udaipur for overnight stay.</span></div>
            <div class="mb-3"><strong>Day 2: Udaipur City Palace &amp; Lakes Sightseeing</strong><br><span class="text-muted">Visit City Palace, Jagdish Temple, Saheliyon Ki Bari, Fateh Sagar Lake, and enjoy evening boating at Lake Pichola.</span></div>
            <div class="mb-0"><strong>Day 3: Nathdwara (Shrinathji) &amp; Eklingji &rarr; Return to Indore</strong><br><span class="text-muted">Morning darshan at Eklingji Temple &amp; Shrinathji Temple in Nathdwara (plus optional Sanwaliya Seth stop) before driving back to Indore.</span></div>
        ',
        'inclusions' => "AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Border Tax\nDriver Allowance & Parking",
        'exclusions' => "Hotel Booking & Meals\nBoat Rides & Monument Tickets\nLocal Guide Fees",
        'duration_days' => 3,
        'duration_nights' => 2,
        'route' => 'Indore → Chittorgarh Fort → Udaipur → Nathdwara → Indore',
        'origin' => 'Indore',
        'destination' => 'Chittorgarh & Udaipur',
        'starting_price' => null,
        'price_note' => 'On Request — Group & Family Friendly',
        'primary_image' => '/assets/images/packages/chittorgarh.jpg',
        'is_featured' => 0,
        'sort_order' => 10,
        'meta_title' => 'Indore to Chittorgarh Fort & Udaipur Tour Package | OM Trip and Travels',
        'meta_description' => 'Book Indore to Chittorgarh Fort, Nathdwara Shrinathji & Udaipur Lake City tour in Tempo Traveller, Force Urbania, or Innova Crysta.',
    ],
    [
        'name' => 'Indore to Jaipur Pink City & Ajmer–Pushkar Tour',
        'slug' => 'indore-to-jaipur',
        'short_description' => 'Royal Pink City tour covering Hawa Mahal, Amber Fort, City Palace Jaipur along with Ajmer Sharif Dargah & Brahma Temple Pushkar.',
        'description' => '<p>Discover Rajasthan\'s vibrant capital on our <strong>Indore to Jaipur, Ajmer &amp; Pushkar Tour</strong>. Ideal for families, wedding guests, and corporate groups travelling in spacious AC Force Urbania, Maharaja Tempo Traveller, or Toyota Innova Crysta.</p><p>Cover iconic Jaipur landmarks — Amber Fort, Hawa Mahal, Jal Mahal, Jantar Mantar, City Palace, and Chokhi Dhani — along with sacred Pushkar Lake &amp; Ajmer.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Jaipur</strong><br><span class="text-muted">Morning pickup from Indore and scenic drive via Kota–Bundi highway. Check in at Jaipur and visit Birla Mandir / Chokhi Dhani village dinner in the evening.</span></div>
            <div class="mb-3"><strong>Day 2: Jaipur Heritage Sightseeing</strong><br><span class="text-muted">Full-day Jaipur tour: Amber Fort, Jal Mahal, Hawa Mahal, City Palace, Jantar Mantar, and colourful Johari &amp; Bapu Bazaar shopping.</span></div>
            <div class="mb-3"><strong>Day 3: Jaipur &rarr; Ajmer &amp; Pushkar</strong><br><span class="text-muted">Drive to Ajmer Dargah Sharif and holy Pushkar Lake &amp; Lord Brahma Temple (only major Brahma temple in the world).</span></div>
            <div class="mb-0"><strong>Day 4: Pushkar / Ajmer &rarr; Return to Indore</strong><br><span class="text-muted">Relaxed morning departure after breakfast, arriving back in Indore by evening/night.</span></div>
        ',
        'inclusions' => "AC Vehicle with Experienced Driver\nFuel Charges & Highway Tolls\nRajasthan Border Permit Tax\nDriver Allowance & Parking",
        'exclusions' => "Hotel Accommodation\nMonument Entry Tickets & Elephant/Jeep Rides\nFood & Meals",
        'duration_days' => 4,
        'duration_nights' => 3,
        'route' => 'Indore → Jaipur → Ajmer → Pushkar → Indore',
        'origin' => 'Indore',
        'destination' => 'Jaipur, Ajmer & Pushkar',
        'starting_price' => null,
        'price_note' => 'On Request — Customized Itineraries',
        'primary_image' => '/assets/images/packages/jaipur.jpg',
        'is_featured' => 0,
        'sort_order' => 11,
        'meta_title' => 'Indore to Jaipur, Ajmer & Pushkar Tour Package | OM Trip and Travels',
        'meta_description' => 'Rent Force Urbania, Maharaja Tempo Traveller, or Innova Crysta from Indore for Jaipur Pink City, Amber Fort, Ajmer & Pushkar tours.',
    ],
    [
        'name' => 'Udaipur City of Lakes & Nathdwara Shrinathji Tour',
        'slug' => 'indore-to-udaipur-nathdwara',
        'short_description' => 'Scenic Mewar tour to Lake Pichola, City Palace Udaipur, Eklingji, Haldighati & Shrinathji Temple Nathdwara.',
        'description' => '<p>Experience the Venice of the East on a serene family trip from Indore to <strong>Udaipur &amp; Nathdwara</strong>. Enjoy royal palaces, boat rides on Lake Pichola, Monsoon Palace views, and peaceful darshan at Shrinathji Mandir in Nathdwara.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Sanwaliya Seth &rarr; Udaipur</strong><br><span class="text-muted">Morning departure from Indore with optional darshan stop at Sanwaliya Seth Mandir. Reach Udaipur by afternoon, visit Fateh Sagar Lake &amp; Bagore Ki Haveli evening folk show.</span></div>
            <div class="mb-3"><strong>Day 2: Royal Udaipur Sightseeing</strong><br><span class="text-muted">Explore City Palace Museum, Jagdish Temple, Pichola Lake boating, Karni Mata Ropeway, and Sajjangarh (Monsoon Palace) sunset.</span></div>
            <div class="mb-0"><strong>Day 3: Eklingji &amp; Nathdwara Shrinathji &rarr; Indore</strong><br><span class="text-muted">Seek blessings at Eklingji Temple &amp; Shri Nathji Temple in Nathdwara before returning to Indore.</span></div>
        ',
        'inclusions' => "AC Vehicle with Driver\nFuel Charges & Highway Tolls\nRajasthan State Tax\nDriver Allowance & Parking",
        'exclusions' => "Hotel Stays & Meals\nBoat & Ropeway Tickets\nPalace Entry Fees",
        'duration_days' => 3,
        'duration_nights' => 2,
        'route' => 'Indore → Sanwaliya Seth → Udaipur → Nathdwara → Indore',
        'origin' => 'Indore',
        'destination' => 'Udaipur & Nathdwara, Rajasthan',
        'starting_price' => null,
        'price_note' => 'On Request — Best Rates',
        'primary_image' => '/assets/images/packages/udaipur.jpg',
        'is_featured' => 0,
        'sort_order' => 12,
        'meta_title' => 'Indore to Udaipur & Nathdwara Shrinathji Tour Package | OM Trip and Travels',
        'meta_description' => 'Book luxury Tempo Traveller, Urbania or SUV from Indore to Udaipur, Lake Pichola, Eklingji and Nathdwara Shrinathji Temple.',
    ],
    [
        'name' => 'Complete Rajasthan Royal Heritage Tour',
        'slug' => 'indore-to-rajasthan-grand-tour',
        'short_description' => 'Grand 7-day Rajasthan road trip from Indore covering Udaipur, Jodhpur, Jaisalmer Desert & Fort, Bikaner, and Jaipur.',
        'description' => '<p>Experience the full majesty of Royal Rajasthan with our <strong>Complete Rajasthan Grand Tour</strong> departing from Indore. Travel together in luxury with 1x1 reclining Maharaja Tempo Travellers or Force Urbania 17-Seaters built for long, fatigue-free desert &amp; heritage circuits.</p><p>Covers the Pink City (<strong>Jaipur</strong>), Blue City (<strong>Jodhpur Mehrangarh Fort</strong>), Golden City &amp; Sam Sand Dunes (<strong>Jaisalmer</strong>), and City of Lakes (<strong>Udaipur</strong>) — with optional extensions to Khatu Shyam Ji, Pushkar, or Mount Abu.</p>',
        'itinerary' => '
            <div class="mb-3"><strong>Day 1: Indore &rarr; Chittorgarh &rarr; Udaipur</strong><br><span class="text-muted">Depart Indore early morning, visit Chittorgarh Fort en route, and arrive in Udaipur for evening lakeside leisure.</span></div>
            <div class="mb-3"><strong>Day 2: Udaipur Sightseeing &rarr; Jodhpur</strong><br><span class="text-muted">Morning Udaipur City Palace tour, then drive via Ranakpur Jain Temple to Jodhpur (The Blue City).</span></div>
            <div class="mb-3"><strong>Day 3: Jodhpur Mehrangarh Fort &rarr; Jaisalmer</strong><br><span class="text-muted">Visit majestic Mehrangarh Fort, Jaswant Thada &amp; Umaid Bhawan Palace, then head toward Jaisalmer.</span></div>
            <div class="mb-3"><strong>Day 4: Jaisalmer Golden Fort &amp; Sam Sand Dunes</strong><br><span class="text-muted">Explore Sonar Quila (Jaisalmer Fort) &amp; Patwon Ki Haveli, followed by sunset camel safari and cultural night at Sam Sand Dunes.</span></div>
            <div class="mb-3"><strong>Day 5: Jaisalmer &rarr; Bikaner / Pushkar &rarr; Jaipur</strong><br><span class="text-muted">Journey toward Jaipur with sightseeing stops along the way.</span></div>
            <div class="mb-3"><strong>Day 6: Jaipur Pink City &amp; Khatu Shyam Ji Option</strong><br><span class="text-muted">Full-day Jaipur Amber Fort, Hawa Mahal, City Palace tour (or morning excursion to Khatu Shyam Ji).</span></div>
            <div class="mb-0"><strong>Day 7: Jaipur &rarr; Return to Indore</strong><br><span class="text-muted">Drive back smoothly to Indore with unforgettable royal Rajasthan memories.</span></div>
        ',
        'inclusions' => "Luxury AC Urbania / Tempo Traveller / SUV\nFuel, Driver Allowance & All Tolls\nRajasthan Inter-District & State Taxes\n24x7 Trip Support",
        'exclusions' => "Hotels & Desert Camp Stay\nMonument Tickets & Camel Safari\nMeals & Personal Expenses",
        'duration_days' => 7,
        'duration_nights' => 6,
        'route' => 'Indore → Udaipur → Jodhpur → Jaisalmer → Jaipur → Indore',
        'origin' => 'Indore',
        'destination' => 'All Rajasthan (Udaipur, Jodhpur, Jaisalmer, Jaipur)',
        'starting_price' => null,
        'price_note' => 'On Request — Fully Customizable',
        'primary_image' => '/assets/images/packages/rajasthan.jpg',
        'is_featured' => 0,
        'sort_order' => 13,
        'meta_title' => 'Complete Rajasthan Tour Package from Indore (Jaipur, Udaipur, Jodhpur, Jaisalmer) | OM Trip and Travels',
        'meta_description' => 'Book 7-day Complete Rajasthan Heritage Tour from Indore by Force Urbania or Maharaja Tempo Traveller covering Udaipur, Chittorgarh, Jodhpur, Jaisalmer & Jaipur.',
    ],
];

$checkStmt = $db->prepare("SELECT id FROM tour_packages WHERE slug = ? LIMIT 1");
$insertStmt = $db->prepare("
    INSERT INTO tour_packages (
        name, slug, short_description, description, itinerary,
        inclusions, exclusions, duration_days, duration_nights,
        route, origin, destination, starting_price, price_note,
        primary_image, is_featured, sort_order, is_active,
        meta_title, meta_description
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)
");
$updateStmt = $db->prepare("
    UPDATE tour_packages SET
        name = ?, short_description = ?, description = ?, itinerary = ?,
        inclusions = ?, exclusions = ?, duration_days = ?, duration_nights = ?,
        route = ?, origin = ?, destination = ?, starting_price = ?, price_note = ?,
        primary_image = ?, is_featured = ?, sort_order = ?, is_active = 1,
        meta_title = ?, meta_description = ?, updated_at = CURRENT_TIMESTAMP
    WHERE id = ?
");

foreach ($rajasthanPackages as $p) {
    $checkStmt->execute([$p['slug']]);
    $existingId = $checkStmt->fetchColumn();
    if ($existingId) {
        $updateStmt->execute([
            $p['name'], $p['short_description'], $p['description'], $p['itinerary'],
            $p['inclusions'], $p['exclusions'], $p['duration_days'], $p['duration_nights'],
            $p['route'], $p['origin'], $p['destination'], $p['starting_price'], $p['price_note'],
            $p['primary_image'], $p['is_featured'], $p['sort_order'],
            $p['meta_title'], $p['meta_description'],
            $existingId,
        ]);
        echo "Updated package: {$p['name']} (ID: {$existingId})\n";
    } else {
        $insertStmt->execute([
            $p['name'], $p['slug'], $p['short_description'], $p['description'], $p['itinerary'],
            $p['inclusions'], $p['exclusions'], $p['duration_days'], $p['duration_nights'],
            $p['route'], $p['origin'], $p['destination'], $p['starting_price'], $p['price_note'],
            $p['primary_image'], $p['is_featured'], $p['sort_order'],
            $p['meta_title'], $p['meta_description'],
        ]);
        echo "Inserted package: {$p['name']}\n";
    }
}

// Link all active tour packages with recommended fleet vehicles (if not yet linked)
$pkgIds = $db->query("SELECT id FROM tour_packages WHERE is_active = 1")->fetchAll(PDO::FETCH_COLUMN);
$vehIds = $db->query("SELECT id FROM vehicles WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_COLUMN);
$linkStmt = $db->prepare("INSERT OR IGNORE INTO package_vehicles (package_id, vehicle_id) VALUES (?, ?)");
foreach ($pkgIds as $pid) {
    foreach ($vehIds as $vid) {
        $linkStmt->execute([(int)$pid, (int)$vid]);
    }
}

echo "Synced recommended vehicles for all " . count($pkgIds) . " active tour packages.\n";
