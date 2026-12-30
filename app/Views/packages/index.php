<?php
/**
 * Packages listing view.
 */
?>
<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container text-center">
        <h1>Tour Packages from Indore</h1>
        <p class="text-white-50 max-w-600 mx-auto">Spiritual darshan &amp; heritage tours to Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Chittorgarh, Jaipur, Udaipur &amp; across Rajasthan and Madhya Pradesh.</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tour Packages</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <!-- Region Filter Tabs -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" id="packageFilterBtns">
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold pkg-filter-btn active" data-filter="all">All Packages (<?= count($packages) ?>)</button>
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold pkg-filter-btn" data-filter="rajasthan">Rajasthan Tours (Khatu Shyam, Sanwaliya Seth, Jaipur, Chittorgarh)</button>
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold pkg-filter-btn" data-filter="mp-other">MP, Shirdi &amp; Dwarka</button>
    </div>

    <div class="row g-4" id="packagesGrid">
        <?php foreach ($packages as $pkg):
            $pkgUrl = '/packages/' . htmlspecialchars($pkg['slug']);
            $pkgPageUrl = $appUrl . $pkgUrl;
            $pkgWaMsg = "Hello OM Trip and Travels, I want to enquire about the " . $pkg['name'] . " tour package. Page: " . $pkgPageUrl;
            $pkgWaUrl = "https://wa.me/{$wa}?text=" . rawurlencode($pkgWaMsg);

            $searchHaystack = strtolower(($pkg['name'] ?? '') . ' ' . ($pkg['destination'] ?? '') . ' ' . ($pkg['route'] ?? ''));
            $isRajasthan = (
                strpos($searchHaystack, 'rajasthan') !== false ||
                strpos($searchHaystack, 'khatu') !== false ||
                strpos($searchHaystack, 'sanwaliya') !== false ||
                strpos($searchHaystack, 'sawariya') !== false ||
                strpos($searchHaystack, 'chittorgarh') !== false ||
                strpos($searchHaystack, 'jaipur') !== false ||
                strpos($searchHaystack, 'udaipur') !== false ||
                strpos($searchHaystack, 'jodhpur') !== false ||
                strpos($searchHaystack, 'jaisalmer') !== false ||
                strpos($searchHaystack, 'nathdwara') !== false ||
                strpos($searchHaystack, 'pushkar') !== false ||
                strpos($searchHaystack, 'ajmer') !== false
            );
            $regionGroup = $isRajasthan ? 'rajasthan' : 'mp-other';

            $pkgImg = $pkg['primary_image'] ?: '/assets/images/packages/ujjain.jpg';
            $pkgImgLocal = (defined('PUBLIC_PATH') ? PUBLIC_PATH : (dirname(__DIR__, 2) . '/public')) . $pkgImg;
            $pkgImgVer = file_exists($pkgImgLocal) ? filemtime($pkgImgLocal) : time();
            $pkgImgSrc = (strpos($pkgImg, 'http') === 0) ? $pkgImg : ($pkgImg . '?v=' . $pkgImgVer);
        ?>
        <div class="col-lg-4 col-md-6 pkg-card-col" data-region="<?= $regionGroup ?>">
            <div class="package-card card h-100">
                <div class="position-relative">
                    <img src="<?= htmlspecialchars($pkgImgSrc) ?>"
                         class="pkg-img" alt="<?= htmlspecialchars($pkg['name']) ?>" loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1590050752117-238cb0fb12b1?auto=format&fit=crop&w=600&q=80'">
                    <?php if ($isRajasthan): ?>
                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 fw-bold shadow-sm">Rajasthan Special</span>
                    <?php endif; ?>
                </div>
                <div class="img-illustration-tag"><i class="bi bi-info-circle me-1"></i>This image is for illustration purpose only</div>
                <div class="card-body d-flex flex-column">
                    <span class="package-badge align-self-start"><?= (int)$pkg['duration_days'] ?> Days / <?= (int)$pkg['duration_nights'] ?> Nights</span>
                    <h2 class="h5 fw-bold mb-2"><a href="<?= $pkgUrl ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($pkg['name']) ?></a></h2>
                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($pkg['route'] ?? 'Indore Outstation Route') ?></p>
                    <p class="text-secondary small mb-3 flex-grow-1"><?= htmlspecialchars($pkg['short_description'] ?? '') ?></p>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-3">
                        <div>
                            <small class="text-muted d-block" style="font-size:0.75rem;">Package Starts At</small>
                            <span class="price-tag"><?= $pkg['starting_price'] ? '₹' . numberFormat((float)$pkg['starting_price']) : 'On Request' ?></span>
                        </div>
                        <a href="<?= $pkgUrl ?>" class="btn btn-sm btn-outline-secondary">Itinerary &rarr;</a>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-call btn-sm w-100" data-log-call="1" data-package-id="<?= $pkg['id'] ?>">
                                <i class="bi bi-telephone-fill me-1"></i>Call Now
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="<?= htmlspecialchars($pkgWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm w-100" data-log-whatsapp="1" data-package-id="<?= $pkg['id'] ?>">
                                <i class="bi bi-whatsapp me-1"></i>WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btns = document.querySelectorAll('.pkg-filter-btn');
    const cols = document.querySelectorAll('.pkg-card-col');
    btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = this.getAttribute('data-filter');
            btns.forEach(function (b) {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-primary');
            });
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');

            cols.forEach(function (col) {
                if (filter === 'all' || col.getAttribute('data-region') === filter) {
                    col.style.display = '';
                } else {
                    col.style.display = 'none';
                }
            });
        });
    });
});
</script>

