<?php
/**
 * Vehicle Selection & Luggage Guide Partial (based on OM Trip and Travels Vehicle Selection Guide).
 * Expects $phone, $phoneSecondary (optional), $wa, $waUrl (optional).
 */
$guidePrimaryPhone = $phone ?? '+91 99269 00522';
$guideAltPhone     = $phoneSecondary ?? '+91 98262 58844';
$guideWa           = $wa ?? '919926900522';
$guideWaUrl        = $waUrl ?? ("https://wa.me/{$guideWa}?text=" . rawurlencode('Hello OM Trip and Travels, please help me choose the right vehicle for my group size and luggage.'));
?>
<section id="vehicle-selection-guide" class="mt-5 pt-4 border-top">
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill mb-2">
            <i class="bi bi-compass me-1"></i>OM Trip and Travels Vehicle Selection Guide
        </span>
        <h2 class="h3 fw-bold mb-2">Which Vehicle Should You Book?</h2>
        <p class="text-muted max-w-700 mx-auto mb-0">
            Choosing the right vehicle is not just about passenger headcount &mdash; it depends on your luggage volume, journey distance, comfort level and road route.
        </p>
    </div>

    <!-- 1. QUICK ANSWER BY PASSENGER COUNT -->
    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h3 class="h5 fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Quick Answer: Which Vehicle Is Right for Your Group?</h3>
                <small class="text-muted">Commercial Force Traveller names include the driver seat; actual passenger configuration is highlighted as <strong>Passengers + Driver</strong>.</small>
            </div>
            <a href="<?= htmlspecialchars($guideWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-whatsapp">
                <i class="bi bi-whatsapp me-1"></i>Ask Our Team
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Your Group Size</th>
                        <th>Recommended Vehicle</th>
                        <th>Passenger Configuration</th>
                        <th>Best For</th>
                        <th class="text-end">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>1&ndash;4</strong></td>
                        <td><a href="/fleet/toyota-fortuner" class="fw-semibold text-decoration-none">Toyota Fortuner</a></td>
                        <td><span class="badge bg-light text-dark border">Up to 6 Passengers + 1 Driver</span></td>
                        <td>Premium family travel, business trips, long-distance travel</td>
                        <td class="text-end"><a href="/fleet/toyota-fortuner" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>4&ndash;6</strong></td>
                        <td><a href="/fleet/innova-crysta" class="fw-semibold text-decoration-none">Toyota Innova Crysta</a></td>
                        <td><span class="badge bg-light text-dark border">7 Passengers + 1 Driver*</span></td>
                        <td>Family holidays, airport transfers, comfortable long-distance travel</td>
                        <td class="text-end"><a href="/fleet/innova-crysta" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>6&ndash;7</strong></td>
                        <td><a href="/fleet/innova-crysta" class="fw-semibold text-decoration-none">Toyota Innova Crysta</a></td>
                        <td><span class="badge bg-light text-dark border">7 Passengers + 1 Driver*</span></td>
                        <td>Families with luggage and longer journeys (upgrade to Urbania if heavy suitcases)</td>
                        <td class="text-end"><a href="/fleet/innova-crysta" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr class="table-warning bg-opacity-25">
                        <td><strong>7&ndash;10 <small class="text-muted">(up to 16)</small></strong></td>
                        <td><a href="/fleet/force-urbania-maharaja" class="fw-bold text-decoration-none">Force Urbania Maharaja</a></td>
                        <td><span class="badge bg-warning text-dark">1x1 VIP Luxury Configuration (7&ndash;16 Pax)</span></td>
                        <td>Luxury group travel with more cabin space than an SUV</td>
                        <td class="text-end"><a href="/fleet/force-urbania-maharaja" class="btn btn-xs btn-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>10&ndash;14</strong></td>
                        <td><a href="/fleet/14-seater-tempo-traveller" class="fw-semibold text-decoration-none">15 Seater Force Traveller</a></td>
                        <td><span class="badge bg-primary-subtle text-primary border">14 Passengers + 1 Driver (14+1)</span></td>
                        <td>Family groups, pilgrimages, tours and airport transfers</td>
                        <td class="text-end"><a href="/fleet/14-seater-tempo-traveller" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>14&ndash;16</strong></td>
                        <td><a href="/fleet/16-seater-tempo-traveller" class="fw-semibold text-decoration-none">17 Seater Force Traveller</a></td>
                        <td><span class="badge bg-primary-subtle text-primary border">16 Passengers + 1 Driver (16+1)</span></td>
                        <td>Weddings, pilgrimages and larger family groups</td>
                        <td class="text-end"><a href="/fleet/16-seater-tempo-traveller" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>17&ndash;20</strong></td>
                        <td><a href="/fleet/21-seater-force-traveller" class="fw-semibold text-decoration-none">21 Seater Force Traveller</a></td>
                        <td><span class="badge bg-primary-subtle text-primary border">20 Passengers + 1 Driver (20+1)</span></td>
                        <td>Large families, corporate groups and multi-day religious tours</td>
                        <td class="text-end"><a href="/fleet/21-seater-force-traveller" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>20&ndash;22</strong></td>
                        <td><a href="/fleet/23-seater-force-traveller" class="fw-semibold text-decoration-none">23 Seater Force Traveller</a></td>
                        <td><span class="badge bg-primary-subtle text-primary border">22 Passengers + 1 Driver (22+1)</span></td>
                        <td>Large group tours, weddings and pilgrimages</td>
                        <td class="text-end"><a href="/fleet/23-seater-force-traveller" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                    <tr>
                        <td><strong>23&ndash;25</strong></td>
                        <td><a href="/fleet/25-seater-tempo-traveller" class="fw-semibold text-decoration-none">26 Seater Force Traveller</a></td>
                        <td><span class="badge bg-primary-subtle text-primary border">25 Passengers + 1 Driver (25+1)</span></td>
                        <td>Large groups, sangat, wedding groups and organised tours</td>
                        <td class="text-end"><a href="/fleet/25-seater-tempo-traveller" class="btn btn-xs btn-outline-primary py-1 px-2">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-light py-2 px-3 small text-muted">
            <i class="bi bi-info-circle text-primary me-1"></i>
            <strong>Configuration Note:</strong> *Toyota Innova Crysta seating depends on captain vs bench seat variant and is confirmed at booking. Simple rule: 7 people with small bags may be comfortable in an Innova Crysta, while 7 people carrying several large suitcases are far more comfortable in a Force Urbania Maharaja.
        </div>
    </div>

    <!-- 2. LUGGAGE GUIDE & REAL EXAMPLES -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 p-4">
                <h3 class="h5 fw-bold mb-2"><i class="bi bi-suitcase2-fill text-primary me-2"></i>Don't Forget the Luggage</h3>
                <p class="text-muted small mb-3">Why we don't recommend booking by seat count alone: imagine 14 passengers carrying 14 large suitcases plus hand bags, wedding gifts or prams &mdash; the right vehicle may be one tier larger.</p>

                <ul class="list-unstyled small mb-3">
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check2-circle text-success mt-1"></i><span><strong>6 guests with heavy luggage:</strong> Innova Crysta or Force Urbania Maharaja keeps bags spacious instead of squeezing a smaller SUV.</span></li>
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check2-circle text-success mt-1"></i><span><strong>10 guests with small bags:</strong> 15 Seater Force Traveller (14+1) works well.</span></li>
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check2-circle text-success mt-1"></i><span><strong>10 guests with large suitcases:</strong> Force Urbania Maharaja or 17 Seater Force Traveller (16+1) offers extra aisle and luggage ease.</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-check2-circle text-success mt-1"></i><span><strong>20 guests with heavy luggage:</strong> 21 Seater (20+1) works for moderate bags; for high suitcase volume we can advise 23/26 Seater or carrier setup.</span></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-header bg-white py-3">
                    <h3 class="h5 fw-bold mb-0"><i class="bi bi-luggage-fill text-primary me-2"></i>A Simple Luggage Guide</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Group Situation</th>
                                <th>Recommended Approach</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Small bags / backpacks</td><td>Normal vehicle capacity may be sufficient</td></tr>
                            <tr><td>One suitcase per passenger</td><td>Choose the vehicle with some spare capacity</td></tr>
                            <tr><td>Large family suitcases</td><td>Consider moving one vehicle category higher</td></tr>
                            <tr><td>International airport pickup</td><td>Allow additional luggage space</td></tr>
                            <tr><td>Wedding luggage / gift boxes</td><td>Tell us before booking</td></tr>
                            <tr><td>Pram / wheelchair / bulky gear</td><td>Inform us in advance</td></tr>
                            <tr><td>Pilgrimage with bags</td><td>Leave extra space rather than filling every seat</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. BEST CHOICES BY TRIP TYPE -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <h4 class="h6 fw-bold text-primary mb-1"><i class="bi bi-house-heart me-1"></i>For Family Holidays</h4>
                <div class="small fw-semibold mb-1">Innova Crysta &rarr; Force Urbania Maharaja &rarr; Force Traveller</div>
                <p class="small text-muted mb-0">Innova Crysta suits small families; larger families enjoy travelling together in Urbania or a Force Traveller.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <h4 class="h6 fw-bold text-primary mb-1"><i class="bi bi-airplane-fill me-1"></i>For Airport Transfers</h4>
                <div class="small fw-semibold mb-1">Innova Crysta &rarr; Force Urbania Maharaja &rarr; Force Traveller</div>
                <p class="small text-muted mb-0">Airport trips mean extra suitcases. International arrivals should never pick a vehicle on headcount alone.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <h4 class="h6 fw-bold text-primary mb-1"><i class="bi bi-brightness-high-fill me-1"></i>For Pilgrimage &amp; Religious Tours</h4>
                <div class="small fw-semibold mb-1">Force Urbania Maharaja &rarr; Force Traveller</div>
                <p class="small text-muted mb-0">Ujjain, Omkareshwar, Maheshwar, Khatu Shyam Ji, Haridwar or Vaishno Devi yatras feel easier when everyone rides together.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <h4 class="h6 fw-bold text-primary mb-1"><i class="bi bi-gem me-1"></i>For Weddings &amp; Baraat Groups</h4>
                <div class="small fw-semibold mb-1">Toyota Fortuner (VIP) / Force Urbania Maharaja &rarr; 15 / 17 / 21 / 23 / 26 Seater</div>
                <p class="small text-muted mb-0">Wedding groups carry extra outfits, gifts and luggage &mdash; always leave spare seat capacity for guest comfort.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-6">
            <div class="card border-0 shadow-sm h-100 p-3">
                <h4 class="h6 fw-bold text-primary mb-1"><i class="bi bi-briefcase-fill me-1"></i>For Corporate Groups</h4>
                <div class="small fw-semibold mb-1">Toyota Fortuner &rarr; Innova Crysta &rarr; Force Urbania &rarr; Force Traveller</div>
                <p class="small text-muted mb-0">Fortuner or Crysta for senior executives; Urbania Maharaja or larger Force Travellers for team offsites and conferences.</p>
            </div>
        </div>
    </div>

    <!-- 4. NEED HELP CHOOSING? CHECKLIST CTA -->
    <div class="card border-0 shadow-sm p-4 p-md-5 bg-light">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h3 class="h4 fw-bold mb-2">Need Help Choosing? Share 7 Quick Details</h3>
                <p class="text-muted small mb-3">
                    The right vehicle is not always the biggest vehicle &mdash; it is the one giving your group the best mix of seating, luggage space, comfort and value. Tell us:
                </p>
                <div class="row g-2 small text-dark">
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> Number of passengers</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> Pickup location &amp; destination</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> Number of large suitcases</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> Travel date(s)</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> Number of small bags</div>
                    <div class="col-sm-6"><i class="bi bi-check2 text-primary me-1"></i> One-way or round trip</div>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-grid gap-2">
                    <a href="tel:<?= htmlspecialchars($guidePrimaryPhone) ?>" class="btn btn-primary fw-bold" data-log-call="1">
                        <i class="bi bi-telephone-fill me-2"></i>Call: <?= htmlspecialchars($guidePrimaryPhone) ?>
                    </a>
                    <a href="tel:<?= htmlspecialchars($guideAltPhone) ?>" class="btn btn-outline-primary fw-semibold" data-log-call="1">
                        <i class="bi bi-telephone me-2"></i>Alt: <?= htmlspecialchars($guideAltPhone) ?>
                    </a>
                    <a href="<?= htmlspecialchars($guideWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp fw-bold" data-log-whatsapp="1">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp Us Your Group Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
