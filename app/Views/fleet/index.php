<?php
/**
 * Fleet listing view.
 */
$phone          = $settings['phone'] ?? env('PHONE_NUMBER', '+91 99269 00522');
$phoneSecondary = $settings['phone_secondary'] ?? env('PHONE_SECONDARY', '+91 98262 58844');
$wa             = $settings['whatsapp_number'] ?? env('WHATSAPP_NUMBER', '919926900522');
$seatBadgeLabels = [
    'force-urbania-maharaja'    => '7–16 Pax (1x1 VIP)',
    '14-seater-tempo-traveller' => '14+1 (14 Pax + 1)',
    '16-seater-tempo-traveller' => '16+1 (16 Pax + 1)',
    '21-seater-force-traveller' => '20+1 (20 Pax + 1)',
    '23-seater-force-traveller' => '22+1 (22 Pax + 1)',
    '25-seater-tempo-traveller' => '25+1 (25 Pax + 1)',
    'innova-crysta'             => '7+1 Pax (Variant*)',
    'toyota-fortuner'           => '6+1 Pax (1–6 Max)',
];
?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container text-center">
        <h1><?= $activeCategory ? htmlspecialchars($activeCategory['name']) . ' on Rent in Indore' : 'Our Vehicle Fleet in Indore' ?></h1>
        <p class="text-white-50 max-w-600 mx-auto">Force Urbania Maharaja, 15, 17, 21, 23 &amp; 26 Seater Force Travellers (14+1 to 25+1 config), Toyota Innova Crysta &amp; Toyota Fortuner.</p>
        <div class="mt-3 mb-2">
            <a href="#vehicle-selection-guide" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-compass me-1"></i>Which Vehicle Should You Book? (Luggage &amp; Group Guide)
            </a>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Fleet</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <!-- FILTERS BAR -->
    <div class="card p-3 mb-4 shadow-sm border-0 bg-light">
        <form method="GET" action="/fleet" class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold mb-1">Filter by Category</label>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/fleet" class="btn btn-sm <?= empty($categorySlug) ? 'btn-primary' : 'btn-outline-secondary' ?>">All Vehicles</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="/fleet?category=<?= htmlspecialchars($cat['slug']) ?><?= $seats ? '&seats='.$seats : '' ?>"
                       class="btn btn-sm <?= $categorySlug === $cat['slug'] ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <label for="seatSelect" class="form-label small fw-bold mb-1">Passenger Capacity</label>
                <select name="seats" id="seatSelect" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="0">All Seating Capacities</option>
                    <option value="6"  <?= $seats === 6 ? 'selected' : '' ?>>Up to 6+1 (Toyota Fortuner)</option>
                    <option value="7"  <?= $seats === 7 ? 'selected' : '' ?>>7+1 Seater (Toyota Innova Crysta)</option>
                    <option value="12" <?= $seats === 12 ? 'selected' : '' ?>>7&ndash;16 Seater (Force Urbania Maharaja)</option>
                    <option value="14" <?= $seats === 14 ? 'selected' : '' ?>>15 Seater Force Traveller (14+1)</option>
                    <option value="16" <?= $seats === 16 ? 'selected' : '' ?>>17 Seater Force Traveller (16+1)</option>
                    <option value="20" <?= $seats === 20 ? 'selected' : '' ?>>21 Seater Force Traveller (20+1)</option>
                    <option value="22" <?= $seats === 22 ? 'selected' : '' ?>>23 Seater Force Traveller (22+1)</option>
                    <option value="25" <?= $seats === 25 ? 'selected' : '' ?>>26 Seater Force Traveller (25+1)</option>
                </select>
                <?php if ($categorySlug): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($categorySlug) ?>">
                <?php endif; ?>
            </div>
            <div class="col-md-3 col-sm-6 text-md-end mt-4">
                <a href="/fleet" class="btn btn-sm btn-link text-muted">Clear Filters</a>
            </div>
        </form>
    </div>

    <!-- VEHICLES GRID -->
    <?php if (empty($vehicles)): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-info-circle display-4 d-block mb-3 text-primary"></i>
        <h5>No vehicles found matching your criteria.</h5>
        <p class="text-muted">We may have custom vans available. Please call us directly for availability.</p>
        <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-primary mt-2"><i class="bi bi-telephone-fill me-1"></i>Call Now: <?= htmlspecialchars($phone) ?></a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php
        $pubPath = defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public');
        foreach ($vehicles as $vIdx => $v):
            $vid = (int)$v['id'];
            $vUrl = '/fleet/' . htmlspecialchars($v['slug']);
            $vPageUrl = $appUrl . $vUrl;
            $vWaMsg = "Hello OM Trip and Travels, I am interested in booking the " . $v['name'] . ". Page: " . $vPageUrl;
            $vWaUrl = "https://wa.me/{$wa}?text=" . rawurlencode($vWaMsg);
            $features = json_decode($v['features'] ?? '[]', true) ?: [];
            $idealFor = json_decode($v['ideal_for'] ?? '[]', true) ?: [];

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
            $carId = "fleet-veh-carousel-{$vid}";
            $intervalMs = 2700 + (($vIdx % 3) * 400);
        ?>
        <div class="col-lg-4 col-md-6">
            <div class="vehicle-card card">
                <div class="card-img-wrap">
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
                                <a href="<?= $vUrl ?>" class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <img src="<?= htmlspecialchars($sPath . '?v=' . $sVer) ?>"
                                         alt="<?= htmlspecialchars($sl['alt_text'] ?: $v['name']) ?>"
                                         class="vehicle-card-img <?= $isStudio ? 'is-studio' : 'is-photo' ?>"
                                         loading="lazy" onerror="this.src='/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg'">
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
                    <a href="<?= $vUrl ?>" class="w-100 h-100 d-flex align-items-center justify-content-center">
                        <img src="<?= htmlspecialchars($sPath . '?v=' . $sVer) ?>" alt="<?= htmlspecialchars($v['name']) ?>" class="vehicle-card-img is-studio" loading="lazy" onerror="this.src='/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg'">
                    </a>
                    <?php endif; ?>
                    <span class="badge-seats"><i class="bi bi-people-fill me-1"></i><?= htmlspecialchars($seatBadgeLabels[$v['slug']] ?? ((int)$v['seats'] . '+1 Config')) ?></span>
                    <span class="badge-category"><?= htmlspecialchars($v['category_name']) ?></span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h3 class="card-title"><a href="<?= $vUrl ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($v['name']) ?></a></h3>
                    <p class="text-muted small mb-2 flex-grow-1"><?= htmlspecialchars($v['short_description'] ?? 'Comfortable AC vehicle with captain seats and ample luggage space.') ?></p>
                    
                    <?php if (!empty($features)): ?>
                    <ul class="vehicle-features mb-3">
                        <?php foreach (array_slice($features, 0, 4) as $feat): ?>
                        <li><i class="bi bi-check2 text-primary"></i> <?= htmlspecialchars($feat) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-auto mb-3">
                        <div>
                            <small class="text-muted d-block" style="font-size:0.75rem;">Rent / Pricing</small>
                            <span class="price-tag"><?= $v['starting_price'] ? '₹' . numberFormat((float)$v['starting_price']) : 'On Request' ?></span>
                        </div>
                        <a href="<?= $vUrl ?>" class="btn btn-sm btn-outline-secondary">View Details</a>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-call btn-sm w-100" data-log-call="1" data-vehicle-id="<?= $v['id'] ?>">
                                <i class="bi bi-telephone-fill me-1"></i>Call Now
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="<?= htmlspecialchars($vWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm w-100" data-log-whatsapp="1" data-vehicle-id="<?= $v['id'] ?>">
                                <i class="bi bi-whatsapp me-1"></i>WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php require APP_PATH . '/Views/partials/vehicle_selection_guide.php'; ?>
</div>

