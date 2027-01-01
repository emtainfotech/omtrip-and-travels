<?php
/**
 * Main public layout — wraps all public pages.
 * Variables available: $content (rendered page HTML), $pageTitle, $metaDescription, etc.
 */
$settings = function(string $k, string $d='') {
    static $m = null;
    if ($m === null) {
        try { $m = (new App\Models\Setting())->getAllFlat(); } catch(\Throwable $e) { $m = []; }
    }
    return htmlspecialchars($m[$k] ?? $d, ENT_QUOTES, 'UTF-8');
};

$phone          = $settings('phone', env('PHONE_NUMBER', '+91 99269 00522'));
$phoneSecondary = $settings('phone_secondary', env('PHONE_SECONDARY', '+91 98262 58844'));
$wa             = $settings('whatsapp_number', env('WHATSAPP_NUMBER', '919926900522'));
$bizName = $settings('business_name', 'OM Trip and Travels');
$appUrl  = rtrim(env('APP_URL', ''), '/');

// SEO defaults (page SEO -> global settings -> safe fallback)
$requestPath     = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$pageTitle       = $pageTitle       ?? $bizName . ' | Urbania & Tempo Traveller in Indore';
$metaDescription = $metaDescription ?? 'Book Urbania, Tempo Traveller, Innova, Fortuner on rent in Indore. Best group travel packages for MP & Rajasthan.';
$defaultKeywords = $settings('default_meta_keywords', 'Force Urbania 16+1 on rent Indore, Force Urbania Maharaja Indore, Tempo Traveller Indore, 14+1 Tempo Traveller Indore, 17+1 Tempo Traveller Indore, 25+1 Tempo Traveller Indore, Indore to Ujjain taxi, Khatu Shyam Ji tour from Indore, Sanwaliya Seth darshan, OM Trip and Travels');
$metaKeywords    = $metaKeywords    ?? $defaultKeywords;
$metaRobots      = $metaRobots      ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$canonical       = $canonical       ?? ($appUrl ? $appUrl . $requestPath : 'https://omtripandtravels.com' . $requestPath);
$ogImage         = $ogImage         ?? ($appUrl ? $appUrl : 'https://omtripandtravels.com') . '/assets/images/og-default.jpg';

// Marketing & Verification IDs configured via Admin SEO Dashboard
$gscVerify      = trim((string) $settings('google_site_verification', ''));
$bingVerify     = trim((string) $settings('bing_site_verification', ''));
$fbVerify       = trim((string) $settings('facebook_domain_verification', ''));
$ga4Id          = trim((string) $settings('ga4_id', ''));
$gtmId          = trim((string) $settings('gtm_id', ''));
$gadsId         = trim((string) $settings('gads_id', ''));
$metaPixelId    = trim((string) $settings('meta_pixel_id', ''));
$clarityId      = trim((string) $settings('clarity_id', ''));
$twitterHandle  = trim((string) $settings('twitter_handle', ''));
$sameAsUrls     = array_values(array_filter([
    trim((string) $settings('google_business_url', '')),
    trim((string) $settings('instagram_url', '')),
    trim((string) $settings('facebook_url', '')),
    trim((string) $settings('youtube_url', '')),
    trim((string) $settings('twitter_url', '')),
]));

$waMsg = $waMsg ?? $settings('wa_message_general', 'Hello OM Trip and Travels, I would like to enquire. Page: {page_url}');
$waMsg = str_replace('{page_url}', $canonical, $waMsg);
$waUrl = 'https://wa.me/' . $wa . '?text=' . rawurlencode($waMsg);

// Flash messages
$flash = App\Core\Session::allFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords, ENT_QUOTES) ?>">
    <meta name="robots" content="<?= htmlspecialchars($metaRobots, ENT_QUOTES) ?>">
    <meta name="author" content="<?= htmlspecialchars($bizName, ENT_QUOTES) ?>">
    <meta name="theme-color" content="#0d5c63">
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES) ?>">
    <link rel="alternate" hreflang="en-IN" href="<?= htmlspecialchars($canonical, ENT_QUOTES) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($canonical, ENT_QUOTES) ?>">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="alternate" type="application/rss+xml" title="<?= htmlspecialchars($bizName, ENT_QUOTES) ?> Feed" href="<?= ($appUrl ?: 'https://omtripandtravels.com') . '/feed.xml' ?>">
    <link rel="author" href="/humans.txt">
    <link rel="apple-touch-icon" href="/assets/images/logo.png">
    <?php if ($gscVerify !== ''): ?>
    <meta name="google-site-verification" content="<?= $gscVerify ?>">
    <?php endif; ?>
    <?php if ($bingVerify !== ''): ?>
    <meta name="msvalidate.01" content="<?= $bingVerify ?>">
    <?php endif; ?>
    <?php if ($fbVerify !== ''): ?>
    <meta name="facebook-domain-verification" content="<?= $fbVerify ?>">
    <?php endif; ?>

    <!-- Subtle Modern Typography (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">

    <!-- Local Geo SEO Tags (Indore, MP) -->
    <meta name="geo.region" content="IN-MP">
    <meta name="geo.placename" content="Indore, Madhya Pradesh">
    <meta name="geo.position" content="22.7533;75.8937">
    <meta name="ICBM" content="22.7533, 75.8937">

    <!-- Open Graph -->
    <meta property="og:type"         content="<?= htmlspecialchars($ogType ?? 'website', ENT_QUOTES) ?>">
    <meta property="og:locale"       content="en_IN">
    <meta property="og:title"        content="<?= htmlspecialchars($ogTitle ?? $pageTitle, ENT_QUOTES) ?>">
    <meta property="og:description"  content="<?= htmlspecialchars($ogDescription ?? $metaDescription, ENT_QUOTES) ?>">
    <meta property="og:image"        content="<?= htmlspecialchars($ogImage, ENT_QUOTES) ?>">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url"          content="<?= htmlspecialchars($canonical, ENT_QUOTES) ?>">
    <meta property="og:site_name"    content="<?= htmlspecialchars($bizName, ENT_QUOTES) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <?php if ($twitterHandle !== ''): ?>
    <meta name="twitter:site"        content="<?= $twitterHandle ?>">
    <?php endif; ?>
    <meta name="twitter:title"       content="<?= htmlspecialchars($pageTitle, ENT_QUOTES) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES) ?>">
    <meta name="twitter:image"       content="<?= htmlspecialchars($ogImage, ENT_QUOTES) ?>">

    <!-- Favicon -->
    <link rel="icon" href="/assets/images/favicon.png" type="image/png">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="/assets/vendor/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <?php
    $styleCssPath = (defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public')) . '/assets/css/style.css';
    $cssVer = file_exists($styleCssPath) ? filemtime($styleCssPath) : time();
    ?>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= $cssVer ?>">

    <!-- JSON-LD: LocalBusiness & WebSite -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": ["TravelAgency", "LocalBusiness"],
        "name": "<?= htmlspecialchars($bizName) ?>",
        "alternateName": "OM Trip and Travels Indore",
        "url": "<?= $appUrl ?: 'https://omtripandtravels.com' ?>",
        "logo": "<?= $appUrl ?: 'https://omtripandtravels.com' ?>/assets/images/logo.png",
        "image": "<?= $appUrl ?: 'https://omtripandtravels.com' ?>/assets/images/og-default.jpg",
        "telephone": "<?= $settings('phone', '+91 99269 00522') ?>",
        "email": "<?= $settings('email', 'info@omtripandtravels.com') ?>",
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 22.7533,
            "longitude": 75.8937
        },
        "contactPoint": [
            {
                "@type": "ContactPoint",
                "telephone": "+91-99269-00522",
                "contactType": "customer service",
                "areaServed": "IN",
                "availableLanguage": ["en", "hi"]
            },
            {
                "@type": "ContactPoint",
                "telephone": "+91-98262-58844",
                "contactType": "reservations",
                "areaServed": "IN",
                "availableLanguage": ["en", "hi"]
            }
        ],
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?= $settings('address', 'C-2/202, Mahesh Gard Line, PO: Army Head Quarter') ?>",
            "addressLocality": "Indore",
            "addressRegion": "Madhya Pradesh",
            "postalCode": "<?= $settings('pincode', '452006') ?>",
            "addressCountry": "IN"
        },
        "areaServed": [
            "Indore", "Ujjain", "Omkareshwar", "Maheshwar", "Mandu", "Bhopal", "Pachmarhi",
            "Khatu Shyam Ji", "Sanwaliya Seth", "Chittorgarh", "Jaipur", "Udaipur", "Rajasthan", "Madhya Pradesh"
        ],
        "openingHours": "Mo-Su 06:00-22:00",
        "priceRange": "₹₹",
        <?php if (!empty($sameAsUrls)): ?>
        "sameAs": <?= json_encode($sameAsUrls, JSON_UNESCAPED_SLASHES) ?>,
        <?php endif; ?>
        "description": "<?= $settings('tagline', 'Urbania & Tempo Traveller Specialists in Indore') ?>"
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?= htmlspecialchars($bizName) ?>",
        "url": "<?= $appUrl ?: 'https://omtripandtravels.com' ?>"
    }
    </script>

    <?php if ($schemaMarkup ?? null): ?>
    <script type="application/ld+json"><?= $schemaMarkup ?></script>
    <?php endif; ?>

    <?php if ($gtmId !== ''): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= $gtmId ?>');</script>
    <?php endif; ?>
    <?php if ($ga4Id !== '' || $gadsId !== ''):
        $gtagPrimary = $ga4Id !== '' ? $ga4Id : $gadsId; ?>
    <!-- Google Analytics / Ads (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $gtagPrimary ?>"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    <?php if ($ga4Id !== ''): ?>gtag('config', '<?= $ga4Id ?>');<?php endif; ?>
    <?php if ($gadsId !== ''): ?>gtag('config', '<?= $gadsId ?>');<?php endif; ?>
    </script>
    <?php endif; ?>
    <?php if ($metaPixelId !== ''): ?>
    <!-- Meta Pixel -->
    <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= $metaPixelId ?>');fbq('track','PageView');</script>
    <?php endif; ?>
    <?php if ($clarityId !== ''): ?>
    <!-- Microsoft Clarity -->
    <script type="text/javascript">(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","<?= $clarityId ?>");</script>
    <?php endif; ?>

    <?= $settings('header_scripts', '') ?>
</head>
<body>
<?php if ($gtmId !== ''): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= $gtmId ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>

<!-- ========== TOP UTILITY BAR ========== -->
<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="top-bar-item">
            <i class="bi bi-geo-alt-fill text-primary me-1"></i>
            <span>Indore, Madhya Pradesh</span>
        </div>
        <div class="top-bar-item d-none d-md-block fw-medium">
            <span>Tempo Traveller | Urbania | SUV | Car Rental for Group Travel</span>
        </div>
        <div class="top-bar-item">
            <i class="bi bi-clock me-1 text-primary"></i>
            <span>Mon – Sun, 6:00 AM – 10:00 PM</span>
        </div>
    </div>
</div>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg sticky-top bg-white site-navbar">
    <div class="container">
        <!-- Mobile Left: Hamburger Toggler -->
        <button class="navbar-toggler border-0 p-0 me-2 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
            <i class="bi bi-list fs-1 text-dark"></i>
        </button>

        <!-- Brand Logo -->
        <a class="navbar-brand py-1 d-flex align-items-center" href="/">
            <img src="/assets/images/logo.svg" alt="OM Trip and Travels" width="210" height="42" class="navbar-brand-logo" onerror="this.src='/assets/images/logo.png'">
        </a>

        <!-- Mobile Right: Call & WhatsApp icons -->
        <div class="d-flex align-items-center gap-2 d-lg-none ms-auto">
            <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn-call-icon-sm" aria-label="Call Now" data-log-call="1">
                <i class="bi bi-telephone-fill"></i>
            </a>
            <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn-wa-icon-sm" aria-label="WhatsApp" data-log-whatsapp="1">
                <i class="bi bi-whatsapp"></i>
            </a>
        </div>

        <!-- Desktop & Mobile Nav Items (Important Links Only) -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link <?= is_active_page('/') ? 'nav-pill-active' : '' ?>" href="/">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= is_active_page('/fleet') ?>" href="/fleet" data-bs-toggle="dropdown">Our Fleet</a>
                    <ul class="dropdown-menu border-0 shadow">
                        <li><a class="dropdown-item" href="/fleet">All Vehicles</a></li>
                        <li><a class="dropdown-item text-primary fw-semibold" href="/fleet#vehicle-selection-guide"><i class="bi bi-compass me-1"></i>Vehicle Selection Guide</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/fleet/force-urbania-maharaja"><span class="badge bg-warning text-dark me-1">VIP</span> Force Urbania Maharaja</a></li>
                        <li><a class="dropdown-item" href="/fleet/force-urbania-16-seater">Force Urbania (16+1 Seater)</a></li>
                        <li><a class="dropdown-item" href="/fleet/14-seater-tempo-traveller">14+1 Seater Tempo Traveller</a></li>
                        <li><a class="dropdown-item" href="/fleet/16-seater-tempo-traveller">17+1 Seater Tempo Traveller</a></li>
                        <li><a class="dropdown-item" href="/fleet/25-seater-tempo-traveller">25+1 Seater Tempo Traveller</a></li>
                        <li><a class="dropdown-item" href="/fleet/innova-crysta">Innova Crysta (7 Seater)</a></li>
                        <li><a class="dropdown-item" href="/fleet/toyota-fortuner">Toyota Fortuner (7 Seater)</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= is_active_page('/packages') ?>" href="/packages" data-bs-toggle="dropdown">Tour Packages</a>
                    <ul class="dropdown-menu border-0 shadow">
                        <li><a class="dropdown-item" href="/packages">All Tour Packages</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/packages/indore-to-ujjain-mahakal-darshan">Indore to Ujjain Mahakal</a></li>
                        <li><a class="dropdown-item" href="/packages/indore-to-omkareshwar-jyotirlinga">Indore to Omkareshwar</a></li>
                        <li><a class="dropdown-item" href="/packages/maheshwar-mandu-heritage-tour">Maheshwar &amp; Mandu</a></li>
                        <li><a class="dropdown-item" href="/packages/pachmarhi-hill-station-tour">Pachmarhi Hill Station</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/packages/indore-to-khatu-shyam-ji">Khatu Shyam Ji &amp; Salasar</a></li>
                        <li><a class="dropdown-item" href="/packages/indore-to-sanwaliya-seth">Sanwaliya Seth &amp; Chittorgarh</a></li>
                        <li><a class="dropdown-item" href="/packages/indore-to-jaipur">Jaipur, Udaipur &amp; Rajasthan</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link <?= is_active_page('/about') ? 'nav-pill-active' : '' ?>" href="/about">About Us</a></li>
                <li class="nav-item"><a class="nav-link <?= is_active_page('/contact') ? 'nav-pill-active' : '' ?>" href="/contact">Contact</a></li>
            </ul>

            <div class="d-none d-lg-flex align-items-center gap-2 flex-shrink-0">
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="nav-phone-pill" data-log-call="1">
                    <i class="bi bi-telephone-fill me-1"></i><?= htmlspecialchars($phone) ?>
                </a>
                <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="nav-wa-square" title="Chat on WhatsApp" data-log-whatsapp="1">
                    <i class="bi bi-whatsapp"></i>
                </a>
            </div>

            <!-- Mobile Drawer Quick Actions -->
            <div class="d-flex d-lg-none gap-2 mt-3 pt-3 border-top">
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-call btn-sm flex-fill" data-log-call="1">
                    <i class="bi bi-telephone-fill me-1"></i><?= htmlspecialchars($phone) ?>
                </a>
                <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm flex-fill" data-log-whatsapp="1">
                    <i class="bi bi-whatsapp me-1"></i>WhatsApp
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- ========== FLASH MESSAGES ========== -->
<?php if (!empty($flash)): ?>
<div class="container mt-2">
    <?php foreach ($flash as $type => $msg): ?>
    <div class="alert alert-<?= htmlspecialchars($type) ?> alert-dismissible auto-dismiss" role="alert">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ========== PAGE CONTENT ========== -->
<?= $content ?>

<?php
$renderSeoContent = trim((string)($seoContent ?? ''));
$renderSeoHeading = trim((string)($pageHeading ?? ''));
if ($renderSeoContent !== ''):
?>
<section class="seo-editorial-band py-4 bg-white border-top">
    <div class="container">
        <div class="p-3 p-md-4 rounded-3 bg-light border">
            <?php if ($renderSeoHeading !== ''): ?>
            <h2 class="h5 fw-bold text-dark mb-2"><?= htmlspecialchars($renderSeoHeading) ?></h2>
            <?php endif; ?>
            <div class="small text-secondary mb-0">
                <?= $renderSeoContent ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========== FOOTER ========== -->
<footer class="pt-5 pb-0 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-logo mb-3"><i class="bi bi-geo-alt-fill text-warning me-1"></i> OM <span class="text-warning">Trip</span> and Travels</div>
                <p class="small" style="color:rgba(255,255,255,.65);"><?= nl2br(htmlspecialchars($settings('footer_about', 'OM Trip and Travels — Indore\'s trusted name for group travel.'))) ?></p>
                <div class="social-links mt-3">
                    <?php if ($settings('facebook_url')): ?><a href="<?= htmlspecialchars($settings('facebook_url')) ?>" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if ($settings('instagram_url')): ?><a href="<?= htmlspecialchars($settings('instagram_url')) ?>" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a><?php endif; ?>
                    <?php if ($settings('youtube_url')): ?><a href="<?= htmlspecialchars($settings('youtube_url')) ?>" target="_blank" rel="noopener"><i class="bi bi-youtube"></i></a><?php endif; ?>
                    <?php if ($settings('twitter_url')): ?><a href="<?= htmlspecialchars($settings('twitter_url')) ?>" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h6>Quick Links</h6>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/fleet">Our Fleet</a></li>
                    <li><a href="/booking">Book Now</a></li>
                    <li><a href="/gallery">Gallery</a></li>
                    <li><a href="/blog">Travel Blog</a></li>
                    <li><a href="/testimonials">Customer Reviews</a></li>
                    <li><a href="/faq">FAQs</a></li>
                    <li><a href="/contact">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6>Routes &amp; Tours</h6>
                <ul>
                    <li><a href="/packages">All Tour Packages</a></li>
                    <li><a href="/packages/indore-to-ujjain">Indore to Ujjain</a></li>
                    <li><a href="/packages/indore-to-omkareshwar">Omkareshwar Darshan</a></li>
                    <li><a href="/packages/indore-to-khatu-shyam-ji">Khatu Shyam Ji</a></li>
                    <li><a href="/packages/indore-to-sanwaliya-seth">Sanwaliya Seth</a></li>
                    <li><a href="/packages/indore-to-chittorgarh-udaipur">Chittorgarh &amp; Udaipur</a></li>
                    <li><a href="/packages/indore-to-jaipur">Jaipur &amp; Rajasthan</a></li>
                    <li><a href="/airport-transfers">Indore Airport Taxi</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6>Contact Us</h6>
                <div class="footer-contact">
                    <div class="d-flex align-items-start mb-2">
                        <span class="contact-icon"><i class="bi bi-geo-alt-fill"></i></span>
                        <span><?= nl2br(htmlspecialchars($settings('address', 'C-2/202, Mahesh Gard Line, Indore, PO: Army Head Quarter, Dist: Indore, Madhya Pradesh - 452006'))) ?></span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="contact-icon"><i class="bi bi-telephone-fill"></i></span>
                        <div>
                            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" class="text-white hover-primary fw-semibold d-block"><?= htmlspecialchars($phone) ?> <small class="text-white-50">(Primary)</small></a>
                            <?php if (!empty($phoneSecondary)): ?>
                            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phoneSecondary)) ?>" class="text-white-50 hover-primary small d-block"><?= htmlspecialchars($phoneSecondary) ?> <span style="opacity:.7;">(Alt)</span></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="contact-icon"><i class="bi bi-whatsapp"></i></span>
                        <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" class="text-white-50"><?= htmlspecialchars($phone) ?></a>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="contact-icon"><i class="bi bi-envelope-fill"></i></span>
                        <a href="mailto:<?= htmlspecialchars($settings('email')) ?>" class="text-white-50"><?= htmlspecialchars($settings('email')) ?></a>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="contact-icon"><i class="bi bi-clock-fill"></i></span>
                        <span><?= htmlspecialchars($settings('working_hours', 'Mon-Sun: 24 Hours')) ?></span>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2 footer-contact-actions pe-lg-5" style="max-width: 320px;">
                    <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-call btn-sm flex-fill" data-log-call="1">
                        <i class="bi bi-telephone-fill me-1"></i>Call Now
                    </a>
                    <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" class="btn btn-whatsapp btn-sm flex-fill" data-log-whatsapp="1">
                        <i class="bi bi-whatsapp me-1"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($bizName) ?>. All rights reserved. <span class="text-white-50 ms-1">&bull; Images are for illustration purpose only.</span></span>
            <span>
                <a href="/privacy" class="text-white-50 me-3">Privacy Policy</a>
                <a href="/terms"   class="text-white-50">Terms &amp; Conditions</a>
            </span>
        </div>
    </div>
</footer>

<!-- ========== FLOATING WHATSAPP ========== -->
<a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener"
   class="floating-whatsapp" title="Chat on WhatsApp" data-log-whatsapp="1" aria-label="WhatsApp Chat">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- ========== BACK TO TOP ========== -->
<div id="back-to-top" title="Back to top" style="display:none;">
    <i class="bi bi-chevron-up"></i>
</div>

<!-- ========== MOBILE BOTTOM ACTION BAR ========== -->
<div class="mobile-action-bar">
    <a href="tel:<?= htmlspecialchars($phone) ?>" class="call-btn" data-log-call="1">
        <i class="bi bi-telephone-fill"></i>Call
    </a>
    <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" class="wa-btn" data-log-whatsapp="1">
        <i class="bi bi-whatsapp"></i>WhatsApp
    </a>
    <a href="/booking" class="enq-btn">
        <i class="bi bi-calendar-check-fill"></i>Book Now
    </a>
</div>

<!-- Bootstrap JS -->
<script src="/assets/vendor/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="/assets/js/main.js"></script>

<?= $settings('footer_scripts', '') ?>
<?= $settings('analytics_code', '') ?>
</body>
</html>

