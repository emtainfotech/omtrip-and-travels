<?php
declare(strict_types=1);

/**
 * bin/generate_seo_files.php
 * Generates static public/sitemap.xml (with image tags for all fleet, MP & Rajasthan
 * tour packages, and published blog articles) and seeds `pages_seo` in SQLite.
 */

require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

use App\Core\Database;
use App\Models\{Vehicle, TourPackage, BlogPost, VehicleCategory};

$baseUrl = 'https://omtripandtravels.com';
$today   = date('Y-m-d');

$vehicles   = (new Vehicle())->getActiveVehicles();
$packages   = (new TourPackage())->getActive();
$posts      = (new BlogPost())->all(['status' => 'published'], 'published_at DESC');
$categories = (new VehicleCategory())->getActive();

$xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
$xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

$staticUrls = [
    ['loc' => '/',                  'priority' => '1.0',  'changefreq' => 'daily'],
    ['loc' => '/fleet',             'priority' => '0.95', 'changefreq' => 'weekly'],
    ['loc' => '/packages',          'priority' => '0.95', 'changefreq' => 'weekly'],
    ['loc' => '/airport-transfers', 'priority' => '0.85', 'changefreq' => 'monthly'],
    ['loc' => '/booking',           'priority' => '0.85', 'changefreq' => 'monthly'],
    ['loc' => '/contact',           'priority' => '0.80', 'changefreq' => 'monthly'],
    ['loc' => '/about',             'priority' => '0.75', 'changefreq' => 'monthly'],
    ['loc' => '/gallery',           'priority' => '0.70', 'changefreq' => 'weekly'],
    ['loc' => '/testimonials',      'priority' => '0.70', 'changefreq' => 'weekly'],
    ['loc' => '/faq',               'priority' => '0.70', 'changefreq' => 'monthly'],
    ['loc' => '/blog',              'priority' => '0.80', 'changefreq' => 'daily'],
    ['loc' => '/privacy',           'priority' => '0.30', 'changefreq' => 'yearly'],
    ['loc' => '/terms',             'priority' => '0.30', 'changefreq' => 'yearly'],
];

foreach ($staticUrls as $u) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . $u['loc'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
    $xml .= "    <priority>{$u['priority']}</priority>\n";
    $xml .= "  </url>\n";
}

foreach ($categories as $cat) {
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/fleet?category=' . $cat['slug'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.85</priority>\n";
    $xml .= "  </url>\n";
}

foreach ($vehicles as $v) {
    $lastmod = !empty($v['updated_at']) ? date('Y-m-d', strtotime($v['updated_at'])) : $today;
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/fleet/' . $v['slug'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.90</priority>\n";
    if (!empty($v['primary_image'])) {
        $xml .= "    <image:image>\n";
        $xml .= "      <image:loc>" . htmlspecialchars($baseUrl . $v['primary_image'], ENT_XML1) . "</image:loc>\n";
        $xml .= "      <image:title>" . htmlspecialchars($v['name'] . ' on Rent in Indore - OM Trip and Travels', ENT_XML1) . "</image:title>\n";
        $xml .= "    </image:image>\n";
    }
    $xml .= "  </url>\n";
}

foreach ($packages as $pkg) {
    $lastmod = !empty($pkg['updated_at']) ? date('Y-m-d', strtotime($pkg['updated_at'])) : $today;
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/packages/' . $pkg['slug'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.90</priority>\n";
    if (!empty($pkg['primary_image'])) {
        $xml .= "    <image:image>\n";
        $xml .= "      <image:loc>" . htmlspecialchars($baseUrl . $pkg['primary_image'], ENT_XML1) . "</image:loc>\n";
        $xml .= "      <image:title>" . htmlspecialchars($pkg['name'] . ' - OM Trip and Travels', ENT_XML1) . "</image:title>\n";
        $xml .= "    </image:image>\n";
    }
    $xml .= "  </url>\n";
}

foreach ($posts as $post) {
    $lastmod = !empty($post['updated_at']) ? date('Y-m-d', strtotime($post['updated_at'])) : $today;
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/blog/' . $post['slug'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
    $xml .= "    <changefreq>monthly</changefreq>\n";
    $xml .= "    <priority>0.75</priority>\n";
    if (!empty($post['featured_image'])) {
        $xml .= "    <image:image>\n";
        $xml .= "      <image:loc>" . htmlspecialchars($baseUrl . $post['featured_image'], ENT_XML1) . "</image:loc>\n";
        $xml .= "      <image:title>" . htmlspecialchars($post['title'], ENT_XML1) . "</image:title>\n";
        $xml .= "    </image:image>\n";
    }
    $xml .= "  </url>\n";
}

$xml .= "</urlset>\n";

$sitemapPath = __DIR__ . '/../public/sitemap.xml';
file_put_contents($sitemapPath, $xml);
echo "Generated public/sitemap.xml (" . strlen($xml) . " bytes, URL count: " . substr_count($xml, '<url>') . ")\n";

// Seed pages_seo table
$db = Database::getInstance()->getPdo();
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pagesSeo = [
    [
        'page_key'         => 'home',
        'title'            => 'OM Trip and Travels | Force Urbania, Maharaja Tempo Traveller & Cab Rental in Indore',
        'meta_description' => 'Book Force Urbania 17-Seater, Maharaja Tempo Traveller, Innova Crysta & Toyota Fortuner on rent in Indore. Tour packages for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur & Rajasthan. Call +91 98262 58844.',
        'canonical'        => "{$baseUrl}/",
        'og_title'         => 'OM Trip and Travels — Luxury Urbania & Tempo Traveller Rental in Indore',
        'og_description'   => 'Indore\'s trusted group travel partner for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Jaipur, Udaipur & MP/Rajasthan tours.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'fleet',
        'title'            => 'Our Fleet — Force Urbania, Maharaja Tempo Traveller, Innova Crysta & Fortuner | OM Trip and Travels',
        'meta_description' => 'Compare and book clean AC white Force Urbania, 1x1 Maharaja Tempo Traveller, 12/17-Seater Tempo Traveller, Innova Crysta & Fortuner in Indore with verified drivers.',
        'canonical'        => "{$baseUrl}/fleet",
        'og_title'         => 'Our Vehicle Fleet in Indore | OM Trip and Travels',
        'og_description'   => 'Explore 17-Seater Force Urbania, Maharaja Tempo Traveller, Innova Crysta & Fortuner available for rent in Indore.',
        'og_image'         => "{$baseUrl}/assets/images/vehicles/urbania-white.jpg",
    ],
    [
        'page_key'         => 'packages',
        'title'            => 'Tour Packages from Indore | Ujjain, Khatu Shyam Ji, Sanwaliya Seth, Jaipur & Rajasthan',
        'meta_description' => 'Explore curated group tour packages from Indore: Ujjain Mahakaleshwar, Omkareshwar, Maheshwar-Mandu, Pachmarhi, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur & Udaipur.',
        'canonical'        => "{$baseUrl}/packages",
        'og_title'         => 'MP & Rajasthan Tour Packages from Indore | OM Trip and Travels',
        'og_description'   => 'Customizable group travel packages for Mahakaleshwar Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh & Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/packages/khatu-shyam.jpg",
    ],
    [
        'page_key'         => 'about',
        'title'            => 'About Us | Urbania & Tempo Traveller Specialists | OM Trip and Travels Indore',
        'meta_description' => 'Learn about OM Trip and Travels, Indore\'s premier car rental and group tour specialist providing safe, sanitized AC Force Urbania, Tempo Traveller & SUVs.',
        'canonical'        => "{$baseUrl}/about",
        'og_title'         => 'About OM Trip and Travels — Indore',
        'og_description'   => 'Trusted by 5,000+ families and corporate groups for pilgrimages, weddings, and outstation tours across MP & Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'contact',
        'title'            => 'Contact Us | Cab & Tempo Traveller Booking Indore (+91 98262 58844)',
        'meta_description' => 'Contact OM Trip and Travels at Scheme 54 Vijay Nagar, Indore for instant quotes on Force Urbania, Tempo Traveller, Innova Crysta, and tour packages.',
        'canonical'        => "{$baseUrl}/contact",
        'og_title'         => 'Contact OM Trip and Travels Indore',
        'og_description'   => 'Call or WhatsApp +91 98262 58844 for instant vehicle quotes in Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'airport-transfers',
        'title'            => 'Indore Airport Taxi & Group Transfers | Devi Ahilyabai Holkar Airport (IDR)',
        'meta_description' => 'Book punctual 24/7 Indore Airport pickup & drop taxis, Force Urbania, Innova Crysta, and Tempo Travellers from Devi Ahilyabai Holkar Airport to Ujjain, Indore & outstation.',
        'canonical'        => "{$baseUrl}/airport-transfers",
        'og_title'         => '24x7 Indore Airport Cab & Urbania Transfers',
        'og_description'   => 'On-time airport transfers at Devi Ahilyabai Holkar Airport (IDR) to Indore hotels, Ujjain & Omkareshwar.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'booking',
        'title'            => 'Booking Request | Hire Urbania, Tempo Traveller & SUV in Indore',
        'meta_description' => 'Request a quick callback and quotation for Force Urbania, Maharaja Tempo Traveller, Innova Crysta, or tour packages from Indore. Call +91 98262 58844.',
        'canonical'        => "{$baseUrl}/booking",
        'og_title'         => 'Quick Booking Enquiry | OM Trip and Travels Indore',
        'og_description'   => 'Submit your trip dates and group size for instant transparent pricing with zero hidden charges.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'gallery',
        'title'            => 'Fleet & Tour Photo Gallery | OM Trip and Travels Indore',
        'meta_description' => 'View real photos of our white Force Urbania, Maharaja Tempo Traveller, Innova Crysta, Fortuner, and MP & Rajasthan pilgrimage destinations.',
        'canonical'        => "{$baseUrl}/gallery",
        'og_title'         => 'Photo Gallery | OM Trip and Travels Indore',
        'og_description'   => 'Browse our modern fleet and spiritual & heritage destination photos.',
        'og_image'         => "{$baseUrl}/assets/images/vehicles/urbania-white.jpg",
    ],
    [
        'page_key'         => 'testimonials',
        'title'            => 'Customer Reviews & Testimonials | OM Trip and Travels Indore',
        'meta_description' => 'Read genuine 5-star reviews from families, pilgrims, wedding planners, and corporate teams who travelled with OM Trip and Travels Indore.',
        'canonical'        => "{$baseUrl}/testimonials",
        'og_title'         => 'Customer Reviews | OM Trip and Travels Indore',
        'og_description'   => 'Verified feedback from our happy travellers across Ujjain, Omkareshwar, Khatu Shyam Ji & Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'faq',
        'title'            => 'Frequently Asked Questions (FAQ) | OM Trip and Travels Indore',
        'meta_description' => 'Answers on Force Urbania & Tempo Traveller per-km rates, driver allowance, state border taxes, AC comfort, and booking policies in Indore.',
        'canonical'        => "{$baseUrl}/faq",
        'og_title'         => 'FAQs | OM Trip and Travels Indore',
        'og_description'   => 'Everything you need to know before booking your group vehicle or pilgrimage tour from Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'blog',
        'title'            => 'Travel Guides & Tips Blog | Indore, MP & Rajasthan Tours | OM Trip and Travels',
        'meta_description' => 'Helpful road trip guides for Mahakaleshwar Ujjain darshan, Force Urbania vs Tempo Traveller comparisons, and top getaways near Indore.',
        'canonical'        => "{$baseUrl}/blog",
        'og_title'         => 'Travel Blog & Road Trip Guides | OM Trip and Travels',
        'og_description'   => 'Expert guides for planning spiritual and family trips from Indore across MP and Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/packages/ujjain.jpg",
    ],
    [
        'page_key'         => 'privacy',
        'title'            => 'Privacy Policy | OM Trip and Travels Indore',
        'meta_description' => 'Privacy policy detailing how OM Trip and Travels handles and protects customer booking enquiries and contact information.',
        'canonical'        => "{$baseUrl}/privacy",
        'og_title'         => 'Privacy Policy | OM Trip and Travels',
        'og_description'   => 'Learn how OM Trip and Travels protects your personal enquiry data.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'terms',
        'title'            => 'Terms and Conditions | OM Trip and Travels Indore',
        'meta_description' => 'Vehicle rental terms, interstate permit rules, toll/parking guidelines, and booking policies of OM Trip and Travels, Indore.',
        'canonical'        => "{$baseUrl}/terms",
        'og_title'         => 'Terms & Conditions | OM Trip and Travels',
        'og_description'   => 'Rental policies and booking guidelines for OM Trip and Travels, Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
];

$check = $db->prepare("SELECT id FROM pages_seo WHERE page_key = ? LIMIT 1");
$ins   = $db->prepare("INSERT INTO pages_seo (page_key, title, meta_description, canonical, og_title, og_description, og_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
$upd   = $db->prepare("UPDATE pages_seo SET title = ?, meta_description = ?, canonical = ?, og_title = ?, og_description = ?, og_image = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");

foreach ($pagesSeo as $row) {
    $check->execute([$row['page_key']]);
    $id = $check->fetchColumn();
    if ($id) {
        $upd->execute([$row['title'], $row['meta_description'], $row['canonical'], $row['og_title'], $row['og_description'], $row['og_image'], $id]);
    } else {
        $ins->execute([$row['page_key'], $row['title'], $row['meta_description'], $row['canonical'], $row['og_title'], $row['og_description'], $row['og_image']]);
    }
}

echo "Seeded " . count($pagesSeo) . " rows into pages_seo.\n";
