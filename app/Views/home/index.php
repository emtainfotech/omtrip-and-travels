<?php
/**
 * Home page view.
 */
$phone   = $settings['phone'] ?? env('PHONE_NUMBER', '+91 99269 00522');
$wa      = $settings['whatsapp_number'] ?? env('WHATSAPP_NUMBER', '919926900522');
$appUrl  = rtrim(env('APP_URL', ''), '/');
?>

<!-- 1. FULL-WIDTH HERO SLIDER (MANAGEABLE FROM ADMIN /admin/banners) -->
<section class="hero-slider-section">
    <div id="heroBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
        <?php if (!empty($banners) && count($banners) > 1): ?>
        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <?php foreach ($banners as $idx => $b): ?>
            <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-current="<?= $idx === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Carousel Inner -->
        <div class="carousel-inner">
            <?php 
            $slideList = !empty($banners) ? $banners : [
                [
                    'title'      => 'Indore to Ujjain Mahakal Darshan',
                    'subtitle'   => 'Experience Divine Bhasma Aarti with Luxury Force Urbania & Tempo Traveller. 24x7 Guaranteed On-Time Pickups.',
                    'image_path' => '/assets/images/banners/banner-ujjain.jpg',
                    'cta_text'   => 'Book Ujjain Darshan',
                    'cta_url'    => '/packages/indore-to-ujjain-mahakal-darshan',
                    'cta_type'   => 'link'
                ]
            ];
            foreach ($slideList as $idx => $b): 
                $ctaUrl = $b['cta_url'] ?: '/packages';
                if ($b['cta_type'] === 'call') {
                    $ctaUrl = 'tel:' . preg_replace('/\s+/', '', $phone);
                } elseif ($b['cta_type'] === 'whatsapp') {
                    $ctaUrl = $waUrl;
                }
                $ctaText = $b['cta_text'] ?: 'Book Tour Package';
            ?>
            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <a href="<?= htmlspecialchars($ctaUrl) ?>" class="hero-slide-link d-block" title="<?= htmlspecialchars($b['title']) ?>" <?= $b['cta_type'] === 'whatsapp' ? 'target="_blank" rel="noopener" data-log-whatsapp="1"' : ($b['cta_type'] === 'call' ? 'data-log-call="1"' : '') ?>>
                    <div class="hero-slide-wrapper">
                        <?php
                        $bannerImg = $b['image_path'];
                        $bannerLocal = (defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public')) . $bannerImg;
                        $bannerVer = file_exists($bannerLocal) ? filemtime($bannerLocal) : time();
                        $bannerSrc = (strpos($bannerImg, 'http') === 0) ? $bannerImg : ($bannerImg . '?v=' . $bannerVer);
                        ?>
                        <img src="<?= htmlspecialchars($bannerSrc) ?>" class="d-block w-100 hero-slide-bg" alt="<?= htmlspecialchars($b['title']) ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
                        <div class="hero-slide-caption">
                            <div class="container">
                                <div class="slide-caption-content text-white">
                                    <span class="slide-badge mb-1"><i class="bi bi-geo-alt-fill text-warning me-1"></i><?= htmlspecialchars($b['title']) ?></span>
                                    <?php if (!empty($b['subtitle'])): ?>
                                    <p class="slide-subtitle d-none d-md-block mb-0"><?= htmlspecialchars($b['subtitle']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($banners) && count($banners) > 1): ?>
        <!-- Navigation Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev" aria-label="Previous">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next" aria-label="Next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
        <?php endif; ?>
    </div>
</section>



<!-- 2. FLOATING QUICK QUOTE CARD -->
<div class="container quick-quote-wrapper" id="quick-quote-card">
    <div class="quick-quote-card">
        <form action="/enquiry/submit" method="POST" class="needs-validation ajax-quote-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">
            <input type="hidden" name="type" value="booking">
            <input type="hidden" name="source_page" value="Home Quick Quote Card">
            <div style="display:none;"><input type="text" name="website_url"></div>

            <div class="row g-3 align-items-center">
                <!-- Title block -->
                <div class="col-lg-2 col-md-12">
                    <div class="quote-title-block">
                        <span class="quote-badge">Plan Your Trip</span>
                        <h4 class="quote-headline mb-0">Get a Quick Quote</h4>
                    </div>
                </div>

                <!-- Input: Pickup Location -->
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <div class="quote-field-box">
                        <label class="form-label-micro"><i class="bi bi-geo-alt text-primary me-1"></i>Pickup Location</label>
                        <select name="pickup_location" class="form-select quote-input" required>
                            <option value="Indore" selected>Indore</option>
                            <option value="Indore Airport (IDR)">Indore Airport (IDR)</option>
                            <option value="Indore Railway Station">Indore Railway Station</option>
                            <option value="Ujjain">Ujjain</option>
                            <option value="Pithampur / Dewas">Pithampur / Dewas</option>
                        </select>
                    </div>
                </div>

                <!-- Input: Destination -->
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="quote-field-box">
                        <label class="form-label-micro"><i class="bi bi-geo-alt-fill text-primary me-1"></i>Destination</label>
                        <input type="text" name="drop_location" class="form-control quote-input" placeholder="e.g. Ujjain, Omkareshwar" required>
                    </div>
                </div>

                <!-- Input: Travel Date -->
                <div class="col-lg-2 col-md-6 col-sm-6">
                    <div class="quote-field-box">
                        <label class="form-label-micro"><i class="bi bi-calendar-event text-primary me-1"></i>Travel Date</label>
                        <input type="date" name="travel_date" class="form-control quote-input" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <!-- Input: Passengers -->
                <div class="col-lg-1 col-md-6 col-sm-6">
                    <div class="quote-field-box">
                        <label class="form-label-micro"><i class="bi bi-people text-primary me-1"></i>Passengers</label>
                        <select name="passengers" class="form-select quote-input" required>
                            <option value="" disabled selected>Select</option>
                            <option value="4">4-6</option>
                            <option value="7">7-8</option>
                            <option value="12">9-12</option>
                            <option value="17">13-17</option>
                            <option value="20">17+</option>
                        </select>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="col-lg-2 col-md-12">
                    <button type="submit" class="btn btn-quote-submit w-100">
                        <i class="bi bi-send-fill me-1"></i> Send Enquiry
                    </button>
                </div>
            </div>

            <!-- Trust micro badges row inside card -->
            <div class="quick-quote-trust-row mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center">
                <div class="trust-micro-item"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>We reply within 15 minutes</div>
                <div class="trust-micro-divider d-none d-md-block">|</div>
                <div class="trust-micro-item"><i class="bi bi-shield-check text-primary me-1"></i>No Hidden Charges</div>
                <div class="trust-micro-divider d-none d-md-block">|</div>
                <div class="trust-micro-item"><i class="bi bi-droplet-fill text-info me-1"></i>Clean &amp; Sanitized Vehicles</div>
                <div class="trust-micro-divider d-none d-md-block">|</div>
                <div class="trust-micro-item"><i class="bi bi-headset text-success me-1"></i>24&times;7 Travel Support</div>
            </div>
        </form>
    </div>
</div>

<!-- 3. TRUST COUNTER STRIP (6 BADGES) -->
<section class="trust-badges-strip py-4">
    <div class="container">
        <div class="row g-3 g-lg-4 text-center">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-calendar4-week"></i></div>
                    <div class="trust-badge-title">10+ Years</div>
                    <div class="trust-badge-desc">of Experience</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-people-fill"></i></div>
                    <div class="trust-badge-title">5,000+</div>
                    <div class="trust-badge-desc">Happy Customers</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <div class="trust-badge-title">Verified</div>
                    <div class="trust-badge-desc">&amp; Experienced Drivers</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="trust-badge-title">GPS Tracked</div>
                    <div class="trust-badge-desc">Vehicles</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="trust-badge-title">Clean &amp;</div>
                    <div class="trust-badge-desc">Sanitized Fleet</div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="bi bi-currency-rupee"></i></div>
                    <div class="trust-badge-title">Best Value</div>
                    <div class="trust-badge-desc">&amp; Transparent Service</div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- 4. OUR FLEET SHOWCASE (RESPONSIVE CARD GRID + AUTO-SLIDING IMAGE CAROUSEL) -->
<section class="py-5 fleet-showcase-section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="section-heading mb-1">Our Fleet &ndash; Choose the Right Vehicle for Your Trip</h2>
                <p class="text-muted mb-0">Well-maintained, comfortable and AC vehicles for every group size and travel need.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
                <a href="/fleet#vehicle-selection-guide" class="btn btn-outline-secondary btn-pill">
                    <i class="bi bi-compass me-1"></i>Selection Guide
                </a>
                <a href="/fleet" class="btn btn-outline-primary btn-pill">
                    View All Vehicles <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <?php
        $badgeMap = [
            'force-urbania-maharaja'     => ['Luxury 1x1 VIP',  'badge-pill-orange'],
            '14-seater-tempo-traveller'  => ['14+1 Config',     'badge-pill-amber'],
            '16-seater-tempo-traveller'  => ['16+1 Config',     'badge-pill-orange'],
            '21-seater-force-traveller'  => ['20+1 Config',     'badge-pill-amber'],
            '23-seater-force-traveller'  => ['22+1 Config',     'badge-pill-orange'],
            '25-seater-tempo-traveller'  => ['25+1 Coach',      'badge-pill-amber'],
            'innova-crysta'              => ['7+1 Variant*',    'badge-pill-orange'],
            'toyota-fortuner'            => ['6+1 Luxury SUV',  'badge-pill-amber'],
        ];
        $seatShortMap = [
            'force-urbania-maharaja'     => '7–16 Pax',
            '14-seater-tempo-traveller'  => '14+1 Pax',
            '16-seater-tempo-traveller'  => '16+1 Pax',
            '21-seater-force-traveller'  => '20+1 Pax',
            '23-seater-force-traveller'  => '22+1 Pax',
            '25-seater-tempo-traveller'  => '25+1 Pax',
            'innova-crysta'              => '7+1 Pax*',
            'toyota-fortuner'            => '6+1 Pax',
        ];
        $pubPath = defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public');
        $fleetList = !empty($featured) ? $featured : [];
        ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 justify-content-center">
            <?php foreach ($fleetList as $vIdx => $v):
                    $vid     = (int)$v['id'];
                    $slug    = $v['slug'];
                    $vPage   = "/fleet/{$slug}";
                    $vWaMsg  = "Hello OM Trip and Travels, I am interested in booking the " . $v['name'] . " (" . (int)$v['seats'] . " Seater) on rent in Indore. Page: " . $appUrl . $vPage;
                    $vWaUrl  = "https://wa.me/{$wa}?text=" . rawurlencode($vWaMsg);
                    [$badgeTxt, $badgeCls] = $badgeMap[$slug] ?? [((int)$v['seats'] . ' Seater'), 'badge-pill-orange'];

                    $features = json_decode($v['features'] ?? '[]', true) ?: [];
                    $idealArr = json_decode($v['ideal_for'] ?? '[]', true) ?: [];
                    $idealTxt = !empty($idealArr) ? implode(', ', array_slice($idealArr, 0, 3)) : ($v['short_description'] ?? '');

                    // Build deduplicated carousel slides (primary_image + all vehicle_images)
                    $slides = [];
                    $seenPaths = [];
                    if (!empty($v['primary_image'])) {
                        $slides[] = ['image_path' => $v['primary_image'], 'alt_text' => $v['name']];
                        $seenPaths[$v['primary_image']] = true;
                    }
                    foreach (($vehicleImages[$vid] ?? []) as $vi) {
                        if (!isset($seenPaths[$vi['image_path']])) {
                            $slides[] = $vi;
                            $seenPaths[$vi['image_path']] = true;
                        }
                    }
                    if (empty($slides)) {
                        $slides[] = ['image_path' => '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg', 'alt_text' => $v['name']];
                    }
                    $carId = "home-veh-carousel-{$vid}";
                    $intervalMs = 2600 + (($vIdx % 4) * 350);
                ?>
                <div class="col">
                    <div class="card mockup-vehicle-card h-100">
                        <div class="mockup-card-img-wrap">
                            <span class="mockup-corner-badge <?= $badgeCls ?>"><?= htmlspecialchars($badgeTxt) ?></span>

                            <?php if (count($slides) > 1): ?>
                            <div id="<?= $carId ?>" class="carousel slide carousel-fade vehicle-card-carousel w-100 h-100" data-bs-ride="carousel" data-bs-interval="<?= $intervalMs ?>" data-bs-pause="hover">
                                <div class="carousel-inner w-100 h-100">
                                    <?php foreach ($slides as $sIdx => $sl):
                                        $sPath = $sl['image_path'];
                                        $sVer  = file_exists($pubPath . $sPath) ? filemtime($pubPath . $sPath) : time();
                                        $isStudio = (strpos($sPath, '/assets/images/vehicles/') === 0
                                            && stripos($sPath, 'interior') === false
                                            && stripos($sPath, 'seats') === false
                                            && stripos($sPath, 'dashboard') === false
                                            && stripos($sPath, 'scenic') === false);
                                    ?>
                                    <div class="carousel-item h-100 <?= $sIdx === 0 ? 'active' : '' ?>">
                                        <a href="<?= $vPage ?>" class="w-100 h-100 d-flex align-items-center justify-content-center">
                                            <img src="<?= htmlspecialchars($sPath . '?v=' . $sVer) ?>"
                                                 alt="<?= htmlspecialchars($sl['alt_text'] ?: $v['name']) ?>"
                                                 class="vehicle-mockup-img <?= $isStudio ? 'is-studio' : 'is-photo' ?>"
                                                 loading="lazy">
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <button class="carousel-control-prev card-carousel-ctrl" type="button" data-bs-target="#<?= $carId ?>" data-bs-slide="prev" aria-label="Previous image">
                                    <span class="bi bi-chevron-left"></span>
                                </button>
                                <button class="carousel-control-next card-carousel-ctrl" type="button" data-bs-target="#<?= $carId ?>" data-bs-slide="next" aria-label="Next image">
                                    <span class="bi bi-chevron-right"></span>
                                </button>
                                <div class="carousel-indicators card-carousel-dots">
                                    <?php foreach (array_slice($slides, 0, 6) as $dIdx => $_): ?>
                                    <button type="button" data-bs-target="#<?= $carId ?>" data-bs-slide-to="<?= $dIdx ?>" class="<?= $dIdx === 0 ? 'active' : '' ?>" aria-label="Slide <?= $dIdx + 1 ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php else:
                                $sPath = $slides[0]['image_path'];
                                $sVer  = file_exists($pubPath . $sPath) ? filemtime($pubPath . $sPath) : time();
                            ?>
                            <a href="<?= $vPage ?>" class="w-100 h-100 d-flex align-items-center justify-content-center">
                                <img src="<?= htmlspecialchars($sPath . '?v=' . $sVer) ?>" alt="<?= htmlspecialchars($v['name']) ?>" class="vehicle-mockup-img is-studio" loading="lazy">
                            </a>
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <h3 class="mockup-vehicle-name mb-2">
                                <a href="<?= $vPage ?>"><?= htmlspecialchars($v['name']) ?></a>
                            </h3>

                            <!-- Specs row -->
                            <div class="mockup-specs-row mb-2">
                                <span class="spec-tag"><i class="bi bi-people-fill me-1"></i><?= htmlspecialchars($seatShortMap[$slug] ?? ((int)$v['seats'] . ' Seats')) ?></span>
                                <span class="spec-tag"><i class="bi bi-snow me-1"></i><?= !empty($v['has_ac']) ? 'AC' : 'Non-AC' ?></span>
                                <?php if (!empty($features[2] ?? $features[0])): ?>
                                <span class="spec-tag"><i class="bi bi-check2-circle me-1"></i><?= htmlspecialchars(mb_strimwidth((string)($features[2] ?? $features[0]), 0, 16, '..')) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Ideal for -->
                            <p class="mockup-ideal-text text-muted mb-3 flex-grow-1">
                                <strong>Ideal for:</strong> <?= htmlspecialchars($idealTxt) ?>
                            </p>

                            <!-- Dual Action Buttons -->
                            <div class="fleet-card-actions">
                                <div class="d-flex gap-2">
                                    <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn-fleet-call flex-fill" data-log-call="1" data-vehicle-id="<?= $vid ?>" title="Call to book <?= htmlspecialchars($v['name']) ?>">
                                        <i class="bi bi-telephone-fill"></i><span>Call Now</span>
                                    </a>
                                    <a href="<?= htmlspecialchars($vWaUrl) ?>" target="_blank" rel="noopener" class="btn-fleet-wa flex-fill" data-log-whatsapp="1" data-vehicle-id="<?= $vid ?>" title="WhatsApp enquiry for <?= htmlspecialchars($v['name']) ?>">
                                        <i class="bi bi-whatsapp"></i><span>WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- 5. CHOOSE BY GROUP SIZE BANNER -->
<section class="choose-group-size-strip text-white">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-5 d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                <div class="temple-icon-wrap flex-shrink-0">
                    <img src="/assets/images/logo-white.svg" alt="OM Trip and Travels" height="42">
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Choose by Group Size</h4>
                    <small class="text-white-50">Find the perfect vehicle as per your travel group.</small>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-2">
                    <div class="col-md-4 col-sm-4">
                        <a href="/fleet?category=suv" class="group-size-card">
                            <div class="group-size-icon"><i class="bi bi-car-front-fill"></i></div>
                            <div class="group-size-content">
                                <div class="group-size-seats">1 &ndash; 7 Seats</div>
                                <div class="group-size-names">Fortuner &amp; Innova <span class="sub">(6+1 &amp; 7+1* Config)</span></div>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-4">
                        <a href="/fleet/force-urbania-maharaja" class="group-size-card">
                            <div class="group-size-icon"><i class="bi bi-truck-front-fill"></i></div>
                            <div class="group-size-content">
                                <div class="group-size-seats">7 &ndash; 16 Seats</div>
                                <div class="group-size-names">Urbania Maharaja <span class="sub">(Luxury 1x1 VIP)</span></div>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-4">
                        <a href="/fleet?category=tempo-traveller" class="group-size-card">
                            <div class="group-size-icon"><i class="bi bi-bus-front-fill"></i></div>
                            <div class="group-size-content">
                                <div class="group-size-seats">14+1 &ndash; 25+1 Pax</div>
                                <div class="group-size-names">Force Travellers <span class="sub">(15/17/21/23/26 Seater)</span></div>
                            </div>
                            <i class="bi bi-chevron-right ms-auto"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- 6. POPULAR ROUTES & PILGRIMAGE PACKAGES FROM INDORE -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase fs-7">Spiritual &amp; Leisure Getaways</span>
            <h2 class="section-title">Popular Tour Routes from Indore</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">Comfortable group travel packages from Indore to Jyotirlingas, hill stations, and royal palaces of Central India.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($packages as $pkg):
                $pkgUrl = '/packages/' . htmlspecialchars($pkg['slug']);
                $pkgPageUrl = $appUrl . $pkgUrl;
                $pkgWaMsg = "Hello OM Trip and Travels, I want to enquire about the " . $pkg['name'] . " tour package. Page: " . $pkgPageUrl;
                $pkgWaUrl = "https://wa.me/{$wa}?text=" . rawurlencode($pkgWaMsg);
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="package-card card">
                    <img src="<?= htmlspecialchars($pkg['primary_image'] ?: '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg') ?>" class="pkg-img" alt="<?= htmlspecialchars($pkg['name']) ?>" loading="lazy" onerror="this.src='/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg'">
                    <div class="card-body d-flex flex-column">
                        <span class="package-badge"><?= (int)$pkg['duration_days'] ?> Days / <?= (int)$pkg['duration_nights'] ?> Nights</span>
                        <h3 class="h6 fw-bold mb-2"><a href="<?= $pkgUrl ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($pkg['name']) ?></a></h3>
                        <p class="text-muted small mb-3 flex-grow-1"><i class="bi bi-pin-map-fill text-danger me-1"></i><?= htmlspecialchars($pkg['route'] ?? 'Indore Outstation Route') ?></p>
                        
                        <div class="row g-2 pt-2 border-top">
                            <div class="col-6">
                                <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-outline-primary btn-sm w-100" data-log-call="1" data-package-id="<?= $pkg['id'] ?>">
                                    <i class="bi bi-telephone-fill me-1"></i>Call
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="<?= htmlspecialchars($pkgWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm w-100" data-log-whatsapp="1" data-package-id="<?= $pkg['id'] ?>">
                                    <i class="bi bi-whatsapp me-1"></i>Enquire
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/packages" class="btn btn-primary px-4 py-2">Explore All Tour Packages <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>



<!-- 6. WHY CHOOSE OM TRIP AND TRAVELS -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase fs-7">Why Travel With Us</span>
            <h2 class="section-title">Why Choose OM Trip and Travels?</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">Families, wedding planners, and corporate teams across Indore count on us for clean vehicles, experienced drivers, and honest rates.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <h3 class="h5 fw-bold mb-2">Experienced Local Drivers</h3>
                    <p class="text-muted small mb-0">Police-verified drivers who know MP &amp; Rajasthan highways, ghat roads, and temple parking areas inside out.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-truck"></i></div>
                    <h3 class="h5 fw-bold mb-2">Freshly Cleaned AC Fleet</h3>
                    <p class="text-muted small mb-0">Force Urbania, 14+1, 16+1 &amp; 25+1 Tempo Travellers, Innova Crysta and Fortuner washed and checked before every pickup.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-wallet2"></i></div>
                    <h3 class="h5 fw-bold mb-2">Straightforward Pricing</h3>
                    <p class="text-muted small mb-0">Upfront quotes with clear per-km fare, driver allowance, toll and parking terms, so there are zero surprises at trip end.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="bi bi-headset"></i></div>
                    <h3 class="h5 fw-bold mb-2">Direct Indore Dispatch</h3>
                    <p class="text-muted small mb-0">Speak directly with our Vijay Nagar office team on +91 99269 00522 or WhatsApp anytime you need support.</p>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- 7. TESTIMONIALS -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase fs-7">Customer Voices</span>
            <h2 class="section-title">What Our Travelers Say</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="stars mb-2">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="bi <?= $s <= (int)$t['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="mb-3 text-secondary small fst-italic">"<?= htmlspecialchars($t['review']) ?>"</p>
                    <div class="d-flex align-items-center">
                        <div class="avatar-circle me-3 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:44px; height:44px;">
                            <?= strtoupper(substr($t['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-0"><?= htmlspecialchars($t['name']) ?></h4>
                            <small class="text-muted"><?= htmlspecialchars($t['location'] ?? 'Indore') ?> &bull; Booked <?= htmlspecialchars($t['vehicle_booked'] ?? 'Travel') ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- 8. LATEST BLOG POSTS -->
<?php if (!empty($blogs)): ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="text-primary fw-bold text-uppercase fs-7">Travel Advice &amp; Guides</span>
                <h2 class="section-title mb-0">Latest From Our Travel Blog</h2>
            </div>
            <a href="/blog" class="btn btn-outline-primary mt-3 mt-md-0">All Articles <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($blogs as $b):
                $bUrl = '/blog/' . htmlspecialchars($b['slug']);
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="blog-card card">
                    <?php
                    $bImg = $b['featured_image'] ?: '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg';
                    $bLocal = (defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public')) . $bImg;
                    $bVer = file_exists($bLocal) ? filemtime($bLocal) : time();
                    $bImgSrc = (strpos($bImg, 'http') === 0) ? $bImg : ($bImg . '?v=' . $bVer);
                    ?>
                    <img src="<?= htmlspecialchars($bImgSrc) ?>" class="blog-img" alt="<?= htmlspecialchars($b['title']) ?>" loading="lazy" onerror="this.src='/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg'">
                    <div class="card-body d-flex flex-column">
                        <span class="blog-category-badge align-self-start mb-2"><?= htmlspecialchars($b['category_name'] ?? 'Travel Guide') ?></span>
                        <h3 class="h6 fw-bold mb-2"><a href="<?= $bUrl ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($b['title']) ?></a></h3>
                        <p class="text-muted small mb-3 flex-grow-1"><?= htmlspecialchars($b['excerpt'] ?? '') ?></p>
                        <div class="d-flex justify-content-between align-items-center text-muted small pt-2 border-top">
                            <span><i class="bi bi-calendar3 me-1"></i><?= formatDate($b['published_at'] ?? $b['created_at']) ?></span>
                            <a href="<?= $bUrl ?>" class="text-primary fw-bold text-decoration-none">Read More &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?php endif; ?>

<!-- 9. FAQ ACCORDION PREVIEW -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <span class="text-primary fw-bold text-uppercase fs-7">Help &amp; Questions</span>
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <div class="section-divider"></div>
                </div>
                <div class="accordion faq-accordion" id="homeFaq">
                    <?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item shadow-sm border-0 mb-2">
                        <h2 class="accordion-header" id="headingFaq<?= $i ?>">
                            <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq<?= $i ?>">
                                <?= htmlspecialchars($faq['question']) ?>
                            </button>
                        </h2>
                        <div id="collapseFaq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#homeFaq">
                            <div class="accordion-body text-muted small">
                                <?= nl2br(htmlspecialchars($faq['answer'])) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="/faq" class="btn btn-outline-secondary btn-sm">View More Questions &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- 10. FINAL CALL TO ACTION STRIP -->
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h2 class="display-6 fw-bold mb-3">Planning a Group Trip from Indore?</h2>
                <p class="lead mb-4 text-white-50">Call us now or send a WhatsApp message with your passenger count and destination for an instant quotation. No online payment required!</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-primary btn-lg px-4" data-log-call="1">
                        <i class="bi bi-telephone-fill me-2"></i>Call: <?= htmlspecialchars($phone) ?>
                    </a>
                    <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4" data-log-whatsapp="1">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp Us Now
                    </a>
                    <a href="/booking" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-envelope-fill me-2"></i>Booking Form
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. QUICK QUOTE CONTACT MODAL -->
<div class="modal fade" id="quickQuoteModal" tabindex="-1" aria-labelledby="quickQuoteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-primary px-2 py-1 mb-1">Instant Travel Quote</span>
                    <h5 class="modal-title fw-bold" id="quickQuoteModalLabel">Where should we send your quote?</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <div class="p-3 mb-3 rounded-3 bg-light border text-muted small">
                    <div class="row g-2">
                        <div class="col-6"><strong>Route:</strong> <span id="modal-route-preview">Indore to Ujjain</span></div>
                        <div class="col-6"><strong>Date:</strong> <span id="modal-date-preview">-</span></div>
                        <div class="col-6"><strong>Passengers:</strong> <span id="modal-passengers-preview">-</span></div>
                        <div class="col-6"><strong>Suggested Fleet:</strong> <span class="text-primary fw-bold">Urbania / Tempo</span></div>
                    </div>
                </div>

                <form id="quickQuoteContactForm" class="needs-validation" novalidate>
                    <input type="hidden" name="type" value="booking">
                    <input type="hidden" name="pickup_location" id="modal-pickup">
                    <input type="hidden" name="drop_location" id="modal-drop">
                    <input type="hidden" name="travel_date" id="modal-date">
                    <input type="hidden" name="passengers" id="modal-passengers">
                    <input type="hidden" name="source_page" value="Home Quick Quote Modal">
                    <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrfToken() ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Rajesh Sharma" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mobile / WhatsApp Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">+91</span>
                            <input type="tel" name="phone" class="form-control" placeholder="99269 00522" pattern="[6-9][0-9]{9}" required>
                        </div>
                        <small class="text-muted">We will send fare options &amp; vehicle photos on WhatsApp.</small>
                    </div>

                    <div id="modal-quote-alert" class="alert d-none mb-3"></div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" id="btn-modal-quote-submit">
                        <i class="bi bi-whatsapp me-2"></i> Get Quote on WhatsApp / Call
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
