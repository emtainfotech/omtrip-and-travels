<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Update settings.footer_about to natural non-AI tone
$pdo->prepare("UPDATE settings SET value = ? WHERE key = 'footer_about'")->execute([
    'OM Trip and Travels is an Indore-based fleet and group tour operator. We run Force Urbania Maharaja, Force Urbania 16+1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta and Toyota Fortuner for family yatras, weddings and outstation trips across MP and Rajasthan.'
]);

// 2. Rewrite blog posts in warm, practical local Indore travel voice (no AI cliches or em-dash spam)
$blogs = [
    1 => [
        'title'   => 'Planning Mahakaleshwar Darshan from Indore: Timings, Route and Vehicle Tips',
        'excerpt' => 'Travelling from Indore to Ujjain for Mahakaleshwar darshan takes around 75 minutes by road. Here is what to know about temple entry, parking, Bhasma Aarti passes and choosing the right cab or van.',
        'content' => '<h2>Indore to Ujjain by Road</h2><p>The highway between Indore and Ujjain is roughly 55 km and usually takes 1 to 1.5 hours depending on traffic near Sanwer and Ujjain entry points. Most families leave Indore early morning or late evening so they have plenty of time around the Mahakal Lok corridor.</p><h2>Temple Darshan &amp; Bhasma Aarti Notes</h2><p>Regular darshan runs through the day, while Bhasma Aarti entry early in the morning requires advance online permission from the temple trust with original ID proof. If you are travelling with senior citizens or kids, afternoon slots after lunch are often calmer.</p><h2>Choosing Your Vehicle</h2><ul><li><strong>4 to 7 passengers:</strong> Toyota Innova Crysta or Fortuner handles the highway smoothly and fits easily in temple parking lots.</li><li><strong>10 to 17 passengers:</strong> A 14+1, 16+1 Tempo Traveller or Force Urbania keeps the whole family in one vehicle instead of splitting across three cars.</li><li><strong>Large groups (18 to 25 people):</strong> A 25+1 Seater Tempo Traveller Coach gives everyone pushback seats and space for prasad and bags.</li></ul><p>Most guests also cover Harsiddhi Mata, Kal Bhairav, and Mangalnath on the same day before returning to Indore for dinner.</p>',
    ],
    2 => [
        'title'   => '7 Road Trips Near Indore You Can Cover in 1 or 2 Days',
        'excerpt' => 'Indore sits right in the middle of Malwa, making it easy to reach Ujjain, Omkareshwar, Maheshwar, Mandu and nearby hill spots in a single weekend with family or friends.',
        'content' => '<h2>Easy Weekend Drives from Indore</h2><p>You do not need a week of leave for a good road trip out of Indore. Several popular temples, forts and monsoon waterfalls sit within 55 to 210 km on well-paved highways.</p><h2>1. Ujjain (55 km)</h2><p>Start with Mahakaleshwar Jyotirlinga and the Mahakal Lok walkway, then visit Harsiddhi Temple, Kal Bhairav and Ram Ghat by evening.</p><h2>2. Omkareshwar (80 km)</h2><p>A scenic ghat drive takes you to Omkareshwar and Mamleshwar Jyotirlinga on the Narmada river. Combining Omkareshwar with Maheshwar works well for a full-day family trip.</p><h2>3. Maheshwar &amp; Mandu (95 to 105 km)</h2><p>Walk along Ahilya Fort and the stone ghats at Maheshwar in the morning, then drive up to Mandu for Jahaz Mahal and Rani Roopmati Pavilion before sunset.</p><h2>4. Jam Gate &amp; Choral Dam (45 to 55 km)</h2><p>Popular with college groups and Sunday family outings, especially between July and February.</p><h2>5. Hanuwantiya &amp; Sailani Island (115 to 140 km)</h2><p>Great backwater views along Indira Sagar dam, easily covered in an Innova or 14+1 Tempo Traveller.</p><h2>6. Pachmarhi (340 km, Overnight)</h2><p>Madhya Pradesh\'s only hill station takes about 7 hours from Indore. A Force Urbania or 14+1 Tempo Traveller makes the Satpura ghats easy for 10 to 16 travelers.</p><h2>7. Sanwaliya Seth &amp; Chittorgarh (240 to 270 km)</h2><p>Leave Indore at 5 AM in an Innova Crysta or Tempo Traveller to reach Mandaphia for darshan and explore Chittorgarh Fort before heading back.</p>',
    ],
    3 => [
        'title'   => 'Force Urbania vs Tempo Traveller: Which Van Fits Your Group Better?',
        'excerpt' => 'Both Force Urbania and 14+1 / 16+1 Tempo Travellers are popular in Indore for family and outstation trips. Here is a practical comparison to help you pick.',
        'content' => '<h2>Picking the Right Van for Your Trip</h2><p>When a family or office group of 10 to 20 people books a trip out of Indore, the most common question on our desk is whether to take a Force Urbania or a Tempo Traveller.</p><h2>When Force Urbania Makes Sense</h2><ul><li>Long highway trips to Jaipur, Udaipur, Khatu Shyam Ji, Shirdi or Dwarka where quiet cabin acoustics and individual AC vents make 8-hour drives much easier.</li><li>Corporate guests, wedding family VIPs, and elderly travelers who appreciate easy step-in height and wide recliner seats.</li></ul><h2>When 14+1, 16+1 or 25+1 Tempo Traveller Works Best</h2><ul><li>Budget-friendly group yatras, school picnics, and big wedding teams where luggage carrier space and high seating capacity matter most.</li><li>Tighter hilly parking or budget multi-day circuits across MP where 14+1 and 16+1 Travellers remain strong value.</li></ul><p>Still unsure? Call our Indore desk at +91 99269 00522 / +91 98262 58844 with your headcount and route, and we will share real photos and exact rates for both options.</p>',
    ],
];
$updBlog = $pdo->prepare("UPDATE blog_posts SET title = ?, excerpt = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
foreach ($blogs as $id => $b) {
    $updBlog->execute([$b['title'], $b['excerpt'], $b['content'], $id]);
}

// 3. Clean package short descriptions (natural, zero em-dashes or stiff phrasing)
$pkgUpdates = [
    1  => 'Same-day Indore to Ujjain cab or van for Mahakaleshwar Jyotirlinga, Mahakal Lok, Harsiddhi and Kal Bhairav darshan.',
    2  => 'Full-day Narmada pilgrimage from Indore covering Omkareshwar and Mamleshwar Jyotirlinga.',
    3  => 'Day tour from Indore to Ahilya Bai Fort & Narmada Ghats in Maheshwar, plus Jahaz Mahal in Mandu.',
    4  => '3-day Satpura hill station road trip from Indore to Pachmarhi viewpoints, caves and waterfalls.',
    5  => 'Comfortable overnight road trip from Indore to Shirdi Sai Baba Temple with family or yatra groups.',
    6  => '2-day heritage tour from Indore to the stone temples and forts of Khajuraho.',
    7  => '4-day family pilgrimage from Indore to Dwarkadhish Temple, Nageshwar Jyotirlinga and Somnath.',
    8  => '3-day Rajasthan darshan yatra from Indore covering Khatu Shyam Ji Temple (Sikar) and Salasar Balaji.',
    9  => 'Weekend trip from Indore via Neemuch to Shri Sanwaliya Seth Ji Mandir (Mandaphia) and Chittorgarh Fort.',
    10 => 'Heritage & darshan circuit from Indore covering Chittorgarh Fort, Lake City Udaipur and Shrinathji Nathdwara.',
    11 => 'Jaipur Pink City tour from Indore covering Hawa Mahal, Amber Fort, City Palace, Ajmer Sharif and Pushkar.',
    12 => '3-day Mewar trip from Indore to Sanwaliya Seth, Udaipur lakes and Shrinathji Temple at Nathdwara.',
    13 => '7-day Rajasthan road trip from Indore covering Udaipur, Jodhpur, Jaisalmer Fort and Jaipur.',
];
$updPkg = $pdo->prepare("UPDATE tour_packages SET short_description = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
foreach ($pkgUpdates as $id => $desc) {
    $updPkg->execute([$desc, $id]);
}

// 4. Natural human customer reviews
$testimonials = [
    1 => 'Booked the 17-seater Force Urbania for 15 family members going from Vijay Nagar to Ujjain and Omkareshwar. Seats were super comfortable for our parents and the driver Ramesh ji knew all parking spots near the temple.',
    2 => 'Took a white Innova Crysta for an early 5 AM Indore airport pickup followed by a 2-day Maheshwar trip. Car arrived 15 minutes early, AC cooling was great, and billing stayed exact to our WhatsApp quote.',
    3 => 'Hired two Tempo Travellers for our office team outing to Pachmarhi. Both vehicles climbed the ghats smoothly and had working music & charging points for everyone.',
];
$updTest = $pdo->prepare("UPDATE testimonials SET review = ? WHERE id = ?");
foreach ($testimonials as $id => $rev) {
    $updTest->execute([$rev, $id]);
}

// 5. Natural vehicle descriptions (no em-dash or stiff phrasing)
$vehUpdates = [
    'force-urbania' => [
        '17-seater white Force Urbania with reclining seats, individual AC vents, USB charging ports and quiet highway cabin.',
        '<p>Force Urbania is our most requested group van for family weddings, corporate trips and long pilgrimages out of Indore. Every passenger gets an individual AC louver, USB charger and generous legroom in a quiet, stable cabin.</p>',
    ],
    'maharaja-tempo-traveller' => [
        '12-seater 1x1 VIP Maharaja Tempo Traveller with wide pushback captain seats, ambient LED roof and chilling AC.',
        '<p>Built for small groups who want sofa-like 1x1 captain seats with wide aisle space. Features individual pushback recliners, LED ceiling lighting, curtains, dual-zone AC and separate rear luggage space.</p>',
    ],
    '14-seater-tempo-traveller' => [
        '14+1 Seater AC Tempo Traveller with quilted pushback seats, USB ports, individual AC vents and music system.',
        '<p>Our 14+1 Seater Tempo Traveller works well for family yatras and group tours to Ujjain, Omkareshwar, Khatu Shyam Ji, Jaipur and Pachmarhi. Equipped with comfortable pushback seats, window curtains and spacious carrier storage.</p>',
    ],
    '16-seater-tempo-traveller' => [
        '17+1 Seater High-Roof Tempo Traveller with overhead luggage racks, reclining seats and individual AC cooling.',
        '<p>Ideal for mid-sized families, wedding guest transfers, and group tours of up to 17 passengers heading to Mathura, Agra, Statue of Unity, Bhedaghat or Rajasthan. Overhead storage racks keep aisle clutter-free on long highways.</p>',
    ],
    '25-seater-tempo-traveller' => [
        '25+1 Seater AC Tempo Traveller Coach built for big family groups, wedding baraats, college tours and long yatras.',
        '<p>Take up to 25 passengers together in one spacious AC coach without booking multiple cars. Comes with comfortable pushback seating, wooden-finish flooring, overhead bays and rooftop luggage space for multi-day trips across India.</p>',
    ],
    'innova-crysta' => [
        'White Toyota Innova Crysta 7/8 seater with beige leather captain seats and dual-zone AC for family or corporate travel.',
        '<p>Our white Toyota Innova Crysta is a dependable choice for Indore airport pickups, corporate guests and family highway drives to Ujjain, Bhopal, Pachmarhi or Rajasthan.</p>',
    ],
    'toyota-fortuner' => [
        'White Toyota Fortuner 7 seater luxury SUV for VIP arrivals, groom/wedding entries and outstation executive travel.',
        '<p>Arrive comfortably in our pristine white Toyota Fortuner featuring tan leather upholstery, ventilated seats, strong climate control and confident road presence for weddings and VIP tours.</p>',
    ],
    'tempo-traveller' => [
        'Classic 12 to 17 seater AC Force Traveller N with pushback seats, carrier space and high-roof cabin.',
        '<p>Our Force Traveller N 12/17 seater vans are cleaned before every trip and fitted with pushback seats, music system and carrier space for family and student group travel.</p>',
    ],
];
$updVeh = $pdo->prepare("UPDATE vehicles SET short_description = ?, description = ?, updated_at = CURRENT_TIMESTAMP WHERE slug = ?");
foreach ($vehUpdates as $slug => [$sd, $fd]) {
    $updVeh->execute([$sd, $fd, $slug]);
}

// 6. Clean FAQs (including Alt phone with / and Vehicle Selection Guide Q&As)
$faqs = [
    1 => 'Call +91 99269 00522 / +91 98262 58844 or message us on WhatsApp with your trip dates, route, passenger count and luggage details. No online card payment is needed to hold your booking.',
    2 => 'Yes. Every Force Urbania Maharaja, Force Urbania 16+1, Tempo Traveller (14+1, 17+1, 25+1), Innova Crysta and Fortuner in our fleet comes with working front and rear AC.',
    3 => 'Yes, we handle 24/7 pickups across Vijay Nagar, Palasia, Rau, Super Corridor, Indore Junction Railway Station and Devi Ahilyabai Holkar Airport (IDR).',
    4 => 'Yes. Our commercial fleet holds All-India tourist permits for trips from Indore to Rajasthan (Khatu Shyam Ji, Jaipur, Udaipur), Gujarat (Dwarka, Somnath, Statue of Unity), Shirdi, Mathura and beyond.',
];
$updFaq = $pdo->prepare("UPDATE faqs SET answer = ? WHERE id = ?");
foreach ($faqs as $id => $ans) {
    $updFaq->execute([$ans, $id]);
}

echo "Updated natural website copy across blogs, packages, testimonials, vehicles, settings & FAQs!\n";
