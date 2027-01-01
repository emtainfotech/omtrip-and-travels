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

$vehModel = new Vehicle();
$vehImgs  = $vehModel->getImagesForVehicleIds(array_column($vehicles, 'id'));
foreach ($vehicles as $v) {
    $lastmod = !empty($v['updated_at']) ? date('Y-m-d', strtotime($v['updated_at'])) : $today;
    $xml .= "  <url>\n";
    $xml .= "    <loc>" . htmlspecialchars($baseUrl . '/fleet/' . $v['slug'], ENT_XML1) . "</loc>\n";
    $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
    $xml .= "    <changefreq>weekly</changefreq>\n";
    $xml .= "    <priority>0.90</priority>\n";
    $seenImgs = [];
    if (!empty($v['primary_image'])) {
        $seenImgs[$v['primary_image']] = $v['name'] . ' on Rent in Indore - OM Trip and Travels';
    }
    foreach (($vehImgs[(int)$v['id']] ?? []) as $vi) {
        if (!empty($vi['image_path']) && !isset($seenImgs[$vi['image_path']])) {
            $seenImgs[$vi['image_path']] = $vi['alt_text'] ?: ($v['name'] . ' - OM Trip and Travels');
        }
    }
    foreach ($seenImgs as $imgPath => $imgTitle) {
        $xml .= "    <image:image>\n";
        $xml .= "      <image:loc>" . htmlspecialchars($baseUrl . $imgPath, ENT_XML1) . "</image:loc>\n";
        $xml .= "      <image:title>" . htmlspecialchars($imgTitle, ENT_XML1) . "</image:title>\n";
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
        'title'            => 'OM Trip and Travels | Force Urbania, Tempo Traveller & Car Rental in Indore',
        'meta_description' => 'Book Force Urbania 16+1, Maharaja 1x1, 14+1, 17+1 & 25+1 Tempo Travellers, Innova Crysta and Fortuner in Indore. Trips for Ujjain, Omkareshwar, Khatu Shyam Ji and Rajasthan. Call +91 99269 00522.',
        'canonical'        => "{$baseUrl}/",
        'og_title'         => 'OM Trip and Travels | Force Urbania & Tempo Traveller Rental in Indore',
        'og_description'   => 'Clean AC vans, Tempo Travellers and SUVs from Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth and Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'fleet',
        'title'            => 'Our Fleet | Force Urbania 16+1, 14+1, 17+1, 25+1 Tempo Traveller, Innova & Fortuner',
        'meta_description' => 'Compare seating and book white Force Urbania 16+1, Maharaja 1x1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta and Toyota Fortuner in Indore with verified drivers.',
        'canonical'        => "{$baseUrl}/fleet",
        'og_title'         => 'Our Vehicle Fleet in Indore | OM Trip and Travels',
        'og_description'   => 'Hire Force Urbania 16+1, 14+1, 17+1, 25+1 Tempo Travellers, Innova Crysta and Fortuner in Indore.',
        'og_image'         => "{$baseUrl}/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg",
    ],
    [
        'page_key'         => 'packages',
        'title'            => 'Tour Packages from Indore | Ujjain, Khatu Shyam Ji, Sanwaliya Seth & Rajasthan',
        'meta_description' => 'Custom road trip and temple darshan packages from Indore to Ujjain Mahakaleshwar, Omkareshwar, Maheshwar, Mandu, Pachmarhi, Khatu Shyam Ji, Sanwaliya Seth and Jaipur.',
        'canonical'        => "{$baseUrl}/packages",
        'og_title'         => 'MP & Rajasthan Tour Packages from Indore | OM Trip and Travels',
        'og_description'   => 'Family and group packages from Indore for Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh and Jaipur.',
        'og_image'         => "{$baseUrl}/assets/images/packages/khatu-shyam.jpg",
    ],
    [
        'page_key'         => 'about',
        'title'            => 'About Us | Force Urbania & Tempo Traveller Desk in Indore | OM Trip and Travels',
        'meta_description' => 'Meet OM Trip and Travels at Mahesh Gard Line, Indore (452006). We run Force Urbania Maharaja, Force Urbania 16+1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta and Fortuner for group travel.',
        'canonical'        => "{$baseUrl}/about",
        'og_title'         => 'About OM Trip and Travels, Indore',
        'og_description'   => 'Local Indore vehicle fleet serving families, weddings and pilgrimages across MP and Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'contact',
        'title'            => 'Contact Us | Cab & Tempo Traveller Booking Indore (+91 99269 00522)',
        'meta_description' => 'Call +91 99269 00522 or +91 98262 58844, or visit OM Trip and Travels at C-2/202, Mahesh Gard Line, PO: Army Head Quarter, Indore - 452006 for Force Urbania, Tempo Traveller and cab quotes.',
        'canonical'        => "{$baseUrl}/contact",
        'og_title'         => 'Contact OM Trip and Travels, Indore',
        'og_description'   => 'Call or WhatsApp +91 99269 00522 for direct vehicle availability and quotes in Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'airport-transfers',
        'title'            => 'Indore Airport Taxi & Group Transfers | Devi Ahilyabai Holkar Airport (IDR)',
        'meta_description' => 'Book on-time pickup and drop cabs, Force Urbania vans and Tempo Travellers at Devi Ahilyabai Holkar Airport (IDR) for Indore city, Ujjain and outstation travel.',
        'canonical'        => "{$baseUrl}/airport-transfers",
        'og_title'         => '24x7 Indore Airport Cab & Urbania Transfers',
        'og_description'   => 'Timely pickups at Devi Ahilyabai Holkar Airport (IDR) to Indore hotels, Ujjain and Omkareshwar.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'booking',
        'title'            => 'Booking Request | Hire Urbania, Tempo Traveller & SUV in Indore',
        'meta_description' => 'Send your dates, pickup point and group size for Force Urbania, Tempo Traveller, Innova Crysta or Fortuner quotes from Indore. Call +91 99269 00522.',
        'canonical'        => "{$baseUrl}/booking",
        'og_title'         => 'Quick Booking Request | OM Trip and Travels Indore',
        'og_description'   => 'Share your travel dates and headcount for direct rates with no online payment needed.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'gallery',
        'title'            => 'Fleet & Tour Photo Gallery | OM Trip and Travels Indore',
        'meta_description' => 'View photos of our Force Urbania Maharaja, Force Urbania 16+1, 14+1, 17+1 and 25+1 Tempo Travellers, Innova Crysta, Fortuner, and MP & Rajasthan routes.',
        'canonical'        => "{$baseUrl}/gallery",
        'og_title'         => 'Photo Gallery | OM Trip and Travels Indore',
        'og_description'   => 'Browse exterior and cabin photos of our Indore fleet and pilgrimage routes.',
        'og_image'         => "{$baseUrl}/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg",
    ],
    [
        'page_key'         => 'testimonials',
        'title'            => 'Customer Reviews & Feedback | OM Trip and Travels Indore',
        'meta_description' => 'Read real reviews from families, wedding planners and corporate teams who hired Force Urbania, Tempo Travellers and SUVs from OM Trip and Travels Indore.',
        'canonical'        => "{$baseUrl}/testimonials",
        'og_title'         => 'Customer Reviews | OM Trip and Travels Indore',
        'og_description'   => 'Customer feedback from trips to Ujjain, Omkareshwar, Pachmarhi, Khatu Shyam Ji and Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'faq',
        'title'            => 'Frequently Asked Questions | Booking & Fare Info | OM Trip and Travels Indore',
        'meta_description' => 'Answers on Force Urbania & Tempo Traveller rates, driver bhatta, state border taxes, AC comfort and outstation booking from Indore.',
        'canonical'        => "{$baseUrl}/faq",
        'og_title'         => 'FAQs | OM Trip and Travels Indore',
        'og_description'   => 'Helpful answers before booking your group van or SUV from Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'blog',
        'title'            => 'Travel Guides & Road Trip Blog | Indore, MP & Rajasthan | OM Trip and Travels',
        'meta_description' => 'Practical travel notes for Mahakaleshwar Ujjain darshan, Urbania vs Tempo Traveller selection and weekend road trips from Indore.',
        'canonical'        => "{$baseUrl}/blog",
        'og_title'         => 'Travel Blog & Road Trip Guides | OM Trip and Travels',
        'og_description'   => 'Route notes and trip planning tips from Indore across MP and Rajasthan.',
        'og_image'         => "{$baseUrl}/assets/images/packages/ujjain.jpg",
    ],
    [
        'page_key'         => 'privacy',
        'title'            => 'Privacy Policy | OM Trip and Travels Indore',
        'meta_description' => 'Privacy policy explaining how OM Trip and Travels handles and protects enquiry and booking contact details.',
        'canonical'        => "{$baseUrl}/privacy",
        'og_title'         => 'Privacy Policy | OM Trip and Travels',
        'og_description'   => 'How OM Trip and Travels handles your enquiry contact details.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
    [
        'page_key'         => 'terms',
        'title'            => 'Terms and Conditions | OM Trip and Travels Indore',
        'meta_description' => 'Standard rental terms, interstate permit rules, toll/parking notes and booking policy of OM Trip and Travels, Indore.',
        'canonical'        => "{$baseUrl}/terms",
        'og_title'         => 'Terms & Conditions | OM Trip and Travels',
        'og_description'   => 'Vehicle rental terms and booking rules for OM Trip and Travels, Indore.',
        'og_image'         => "{$baseUrl}/assets/images/og-default.jpg",
    ],
];

// Ensure enhanced SEO columns exist on pages_seo
$existingCols = [];
foreach ($db->query("PRAGMA table_info(pages_seo)") as $col) {
    $existingCols[] = $col['name'];
}
$extraCols = [
    'meta_keywords' => 'TEXT NULL',
    'robots'        => "TEXT NULL DEFAULT 'index, follow'",
    'page_heading'  => 'TEXT NULL',
    'seo_content'   => 'TEXT NULL',
];
foreach ($extraCols as $colName => $colDef) {
    if (!in_array($colName, $existingCols, true)) {
        $db->exec("ALTER TABLE `pages_seo` ADD COLUMN `{$colName}` {$colDef}");
    }
}

$defaultKeywordsByPage = [
    'home'              => 'Force Urbania 16+1 Indore, Force Urbania Maharaja Indore, Tempo Traveller Indore, 14+1 Tempo Traveller, 17+1 Tempo Traveller, 25+1 Tempo Traveller, Indore to Ujjain taxi, Khatu Shyam Ji tour Indore, OM Trip and Travels',
    'fleet'             => 'Force Urbania on rent Indore, Force Urbania Maharaja 1x1, 14+1 Seater Tempo Traveller, 17+1 Seater Tempo Traveller, 25+1 Seater Coach, Innova Crysta Indore, Toyota Fortuner rental Indore, Vehicle selection calculator',
    'packages'          => 'Indore tour packages, Indore to Ujjain Mahakal darshan, Indore to Omkareshwar package, Khatu Shyam Ji tour from Indore, Sanwaliya Seth Chittorgarh tour, Jaipur Udaipur Rajasthan tour, Pachmarhi tour Indore',
    'about'             => 'OM Trip and Travels Indore, Mahesh Gard Line Indore travel agency, Tempo Traveller operator Indore, Force Urbania fleet owner Indore, verified outstation drivers MP',
    'contact'           => 'OM Trip and Travels contact number, +91 99269 00522, +91 98262 58844, Mahesh Gard Line Indore 452006, Tempo Traveller booking phone Indore',
    'airport-transfers' => 'Indore airport taxi IDR, Devi Ahilyabai Holkar airport cab, Indore airport to Ujjain taxi, Innova Crysta airport pickup Indore, group airport transfer Urbania',
    'booking'           => 'Book Tempo Traveller Indore, hire Force Urbania Indore, outstation cab booking Indore, zero advance online booking Indore, wedding car rental Indore',
    'gallery'           => 'OM Trip and Travels photos, Force Urbania interior photos, Maharaja 1x1 seats photos, Tempo Traveller cabin Indore, Rajasthan yatra tour photos',
    'testimonials'      => 'OM Trip and Travels reviews, Indore Tempo Traveller feedback, Force Urbania customer rating, Ujjain Khatu Shyam yatra reviews',
    'faq'               => 'Tempo Traveller fare FAQ Indore, Force Urbania luggage guide, outstation toll parking permit rules MP, OM Trip and Travels booking helpline',
    'blog'              => 'Indore travel blog, Ujjain Mahakal Bhasma Aarti travel guide, Force Urbania vs Tempo Traveller guide, Indore to Rajasthan road trip tips',
    'privacy'           => 'OM Trip and Travels privacy policy, customer booking data protection Indore',
    'terms'             => 'OM Trip and Travels terms and conditions, Indore cab rental rules, driver bhatta toll state tax terms',
];

$check = $db->prepare("SELECT id, meta_keywords FROM pages_seo WHERE page_key = ? LIMIT 1");
$ins   = $db->prepare("INSERT INTO pages_seo (page_key, title, meta_description, meta_keywords, robots, canonical, og_title, og_description, og_image) VALUES (?, ?, ?, ?, 'index, follow', ?, ?, ?, ?)");
$upd   = $db->prepare("UPDATE pages_seo SET title = ?, meta_description = ?, meta_keywords = COALESCE(NULLIF(meta_keywords, ''), ?), robots = COALESCE(NULLIF(robots, ''), 'index, follow'), canonical = ?, og_title = ?, og_description = ?, og_image = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");

foreach ($pagesSeo as $row) {
    $kw = $defaultKeywordsByPage[$row['page_key']] ?? $defaultKeywordsByPage['home'];
    $check->execute([$row['page_key']]);
    $existing = $check->fetch();
    if ($existing) {
        $upd->execute([$row['title'], $row['meta_description'], $kw, $row['canonical'], $row['og_title'], $row['og_description'], $row['og_image'], $existing['id']]);
    } else {
        $ins->execute([$row['page_key'], $row['title'], $row['meta_description'], $kw, $row['canonical'], $row['og_title'], $row['og_description'], $row['og_image']]);
    }
}

// Seed default_meta_keywords in settings if missing
$chkSet = $db->prepare("SELECT id FROM settings WHERE `key` = 'default_meta_keywords' LIMIT 1");
$chkSet->execute();
if (!$chkSet->fetchColumn()) {
    $db->prepare("INSERT INTO settings (`key`, `value`, `type`, `group`, `label`) VALUES ('default_meta_keywords', ?, 'textarea', 'seo', 'Global Default Meta Keywords')")
       ->execute([$defaultKeywordsByPage['home']]);
}

// Also generate public/feed.xml (RSS 2.0 Syndication & Google Discover Feed)
$rss = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$rss .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
$rss .= "  <channel>\n";
$rss .= "    <title>OM Trip and Travels Indore — Travel Guides &amp; Tour Packages</title>\n";
$rss .= "    <link>{$baseUrl}/</link>\n";
$rss .= "    <description>Latest road trip guides, pilgrimage packages (Ujjain, Omkareshwar, Khatu Shyam Ji, Rajasthan) and Force Urbania / Tempo Traveller fleet updates from Indore.</description>\n";
$rss .= "    <language>en-in</language>\n";
$rss .= "    <lastBuildDate>" . gmdate(DATE_RSS) . "</lastBuildDate>\n";
$rss .= "    <atom:link href=\"{$baseUrl}/feed.xml\" rel=\"self\" type=\"application/rss+xml\" />\n";
foreach ($posts as $b) {
    $link = $baseUrl . '/blog/' . $b['slug'];
    $pub  = !empty($b['published_at']) ? date(DATE_RSS, strtotime($b['published_at'])) : gmdate(DATE_RSS);
    $desc = strip_tags($b['meta_description'] ?? $b['excerpt'] ?? $b['title']);
    $rss .= "    <item>\n";
    $rss .= "      <title>" . htmlspecialchars($b['title'], ENT_XML1) . "</title>\n";
    $rss .= "      <link>" . htmlspecialchars($link, ENT_XML1) . "</link>\n";
    $rss .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1) . "</guid>\n";
    $rss .= "      <pubDate>{$pub}</pubDate>\n";
    $rss .= "      <category>Travel Guide</category>\n";
    $rss .= "      <description>" . htmlspecialchars($desc, ENT_XML1) . "</description>\n";
    $rss .= "    </item>\n";
}
foreach (array_slice($packages, 0, 12) as $pk) {
    $link = $baseUrl . '/packages/' . $pk['slug'];
    $pub  = !empty($pk['updated_at']) ? date(DATE_RSS, strtotime($pk['updated_at'])) : gmdate(DATE_RSS);
    $desc = strip_tags($pk['meta_description'] ?? $pk['name']);
    $rss .= "    <item>\n";
    $rss .= "      <title>" . htmlspecialchars($pk['name'], ENT_XML1) . "</title>\n";
    $rss .= "      <link>" . htmlspecialchars($link, ENT_XML1) . "</link>\n";
    $rss .= "      <guid isPermaLink=\"true\">" . htmlspecialchars($link, ENT_XML1) . "</guid>\n";
    $rss .= "      <pubDate>{$pub}</pubDate>\n";
    $rss .= "      <category>Tour Package</category>\n";
    $rss .= "      <description>" . htmlspecialchars($desc, ENT_XML1) . "</description>\n";
    $rss .= "    </item>\n";
}
$rss .= "  </channel>\n</rss>\n";
file_put_contents(__DIR__ . '/../public/feed.xml', $rss);

echo "Seeded " . count($pagesSeo) . " rows into pages_seo and generated public/feed.xml (" . strlen($rss) . " bytes).\n";
