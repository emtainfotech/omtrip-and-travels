<?php
$phone404 = env('PHONE_NUMBER', '+91 99269 00522');
?>
<div class="container py-5 text-center my-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="display-1 fw-bold text-primary mb-2">404</div>
            <h1 class="h2 fw-bold mb-3">We Could Not Find That Page</h1>
            <p class="text-muted lead mb-4">The link may be outdated or typed slightly wrong. You can browse our Indore vehicle fleet, check our Ujjain and Rajasthan tour packages, or call our desk directly.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                <a href="/" class="btn btn-primary px-4 py-2"><i class="bi bi-house-door-fill me-2"></i>Back to Home</a>
                <a href="/fleet" class="btn btn-outline-primary px-4 py-2"><i class="bi bi-truck-front me-2"></i>Our Fleet</a>
                <a href="/packages" class="btn btn-outline-secondary px-4 py-2"><i class="bi bi-map me-2"></i>Tour Packages</a>
                <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone404)) ?>" class="btn btn-whatsapp px-4 py-2"><i class="bi bi-telephone-fill me-2"></i>Call <?= htmlspecialchars($phone404) ?></a>
            </div>
        </div>
    </div>
</div>

