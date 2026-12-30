<?php
/**
 * About Us view.
 */
$phone = $settings['phone'] ?? env('PHONE_NUMBER', '+91 99269 00522');
$wa    = $settings['whatsapp_number'] ?? env('WHATSAPP_NUMBER', '919926900522');
?>
<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container text-center">
        <h1>About OM Trip and Travels</h1>
        <p class="text-white-50 max-w-600 mx-auto">Based at Mahesh Gard Line, Indore (452006), we run our own fleet of Force Urbania vans, Tempo Travellers and SUVs for family and group trips.</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <!-- STORY & MISSION -->
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <span class="text-primary fw-bold text-uppercase fs-7">Who We Are</span>
            <h2 class="display-6 fw-bold mb-3">Family &amp; Group Travel Desk in Indore</h2>
            <p class="text-secondary mb-3">We started OM Trip and Travels in Indore after seeing how hard it was for local families, wedding hosts, and temple yatra organizers to book clean 12-to-25 seater vehicles with polite, dependable drivers on short notice.</p>
            <p class="text-secondary mb-4">From our office at <strong>C-2/202, Mahesh Gard Line (PO: Army Head Quarter), Indore</strong>, we operate <strong>Force Urbania Maharaja (7 to 16 passengers)</strong> and <strong>Force Urbania 16+1 vans</strong>, <strong>14+1, 17+1 and 25+1 Seater Tempo Travellers</strong>, plus white <strong>Toyota Innova Crysta</strong> and <strong>Fortuner</strong> cars for families and VIP guests.</p>
            
            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 border rounded bg-light text-center">
                        <div class="h3 fw-bold text-primary mb-0">5,000+</div>
                        <small class="text-muted">Outstation &amp; Darshan Trips</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 border rounded bg-light text-center">
                        <div class="h3 fw-bold text-primary mb-0">On Time</div>
                        <small class="text-muted">Verified Drivers &amp; Clean AC Fleet</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg"
                 alt="OM Trip and Travels Tempo Traveller at Mahakaleshwar Temple Ujjain" class="img-fluid rounded shadow-lg">
            <div class="img-illustration-tag is-rounded mt-2">
                <i class="bi bi-info-circle me-1"></i>This image is for illustration purpose only
            </div>
        </div>
    </div>

    <!-- CORE VALUES -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="p-4 border rounded shadow-sm h-100 bg-white">
                <div class="display-6 text-primary mb-3"><i class="bi bi-shield-check"></i></div>
                <h3 class="h5 fw-bold mb-2">Well-Kept Vehicles &amp; Local Drivers</h3>
                <p class="text-muted small mb-0">Every vehicle is serviced on schedule, washed before each booking, and driven by experienced highway drivers who know Madhya Pradesh and Rajasthan routes well.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded shadow-sm h-100 bg-white">
                <div class="display-6 text-primary mb-3"><i class="bi bi-cash-stack"></i></div>
                <h3 class="h5 fw-bold mb-2">Honest, Clear Pricing</h3>
                <p class="text-muted small mb-0">We confirm per-km or package rates, driver allowance, tolls and state tax clearly on WhatsApp or call before your trip starts, with no surprise add-ons later.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border rounded shadow-sm h-100 bg-white">
                <div class="display-6 text-primary mb-3"><i class="bi bi-heart-pulse-fill"></i></div>
                <h3 class="h5 fw-bold mb-2">Comfortable for Elders &amp; Families</h3>
                <p class="text-muted small mb-0">Whether you are taking parents to Mahakaleshwar, Omkareshwar, Khatu Shyam Ji or Sanwaliya Seth, our pushback seats and steady driving keep everyone relaxed.</p>
            </div>
        </div>
    </div>

    <!-- OFFICE ADDRESS & DETAILS -->
    <div class="p-4 p-md-5 bg-light rounded shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <h3 class="h4 fw-bold mb-2">Visit Our Indore Office</h3>
                <p class="text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i><?= nl2br(htmlspecialchars($settings['address'] ?? 'C/O Udayraj Singh Kushwah, C-2/202, Mahesh Gard Line, Indore, PO: Army Head Quarter, Dist: Indore, Madhya Pradesh - 452006')) ?></p>
                <p class="text-muted mb-0"><i class="bi bi-clock-fill text-primary me-2"></i><strong>Working Hours:</strong> <?= htmlspecialchars($settings['working_hours'] ?? '24 Hours / 7 Days a week') ?></p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="btn btn-primary px-4 py-2 me-2 mb-2">
                    <i class="bi bi-telephone-fill me-1"></i>Call Office
                </a>
                <a href="/contact" class="btn btn-outline-secondary px-4 py-2 mb-2">Get Directions</a>
            </div>
        </div>
    </div>
</div>

