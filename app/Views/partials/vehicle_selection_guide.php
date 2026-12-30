<?php
/**
 * Redesigned Vehicle Selection & Luggage Guide + Interactive Vehicle Calculator.
 * Aligned to OM Trip and Travels 7-Vehicle Fleet.
 * Expects $phone, $phoneSecondary (optional), $wa, $waUrl (optional).
 */
$guidePrimaryPhone = $phone ?? '+91 99269 00522';
$guideAltPhone     = $phoneSecondary ?? '+91 98262 58844';
$guideWa           = $wa ?? '919926900522';
$guideWaUrl        = $waUrl ?? ("https://wa.me/{$guideWa}?text=" . rawurlencode('Hello OM Trip and Travels, please help me choose the right vehicle for my group size and luggage.'));
?>
<section id="vehicle-selection-guide" class="vsg-section mt-5 pt-4 border-top">
    <div class="text-center mb-4">
        <span class="vsg-eyebrow mb-2">
            <i class="bi bi-compass-fill"></i>OM Trip and Travels Vehicle Selection Guide
        </span>
        <h2 class="h2 fw-bold mb-2">Which Vehicle Should You Book?</h2>
        <p class="text-muted max-w-700 mx-auto mb-0">
            Use our quick Vehicle &amp; Luggage Calculator below or compare our 7 fleet options by group size, suitcase space, and trip type.
        </p>
    </div>

    <!-- 1. INTERACTIVE VEHICLE & LUGGAGE CALCULATOR -->
    <div class="vsg-calc-shell mb-5">
        <div class="vsg-calc-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h3 class="h5 fw-bold mb-0"><i class="bi bi-calculator-fill text-warning me-2"></i>Vehicle &amp; Luggage Calculator</h3>
                <small class="text-white-50">Adjust passengers, suitcases, and preference for an instant fleet recommendation.</small>
            </div>
            <span class="badge bg-light text-dark fw-semibold px-3 py-2 rounded-pill">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Instant Match
            </span>
        </div>

        <div class="row g-0">
            <!-- Left: Interactive Controls -->
            <div class="col-lg-6 vsg-calc-controls">
                <div class="row g-3">
                    <!-- Passengers Control -->
                    <div class="col-sm-6">
                        <label for="calcPaxRange" class="form-label small fw-bold text-dark mb-1">
                            <i class="bi bi-people-fill text-primary me-1"></i>Passengers
                        </label>
                        <div class="vsg-stepper-box mb-2">
                            <button type="button" class="vsg-step-btn" data-step="pax" data-delta="-1" aria-label="Decrease passengers">&minus;</button>
                            <span class="vsg-step-val" id="calcPaxVal">8</span>
                            <button type="button" class="vsg-step-btn" data-step="pax" data-delta="1" aria-label="Increase passengers">+</button>
                        </div>
                        <input type="range" id="calcPaxRange" class="vsg-range" min="1" max="25" value="8">
                        <div class="d-flex justify-content-between text-muted" style="font-size:0.7rem;">
                            <span>1 Pax</span><span>14 Pax</span><span>25 Pax</span>
                        </div>
                    </div>

                    <!-- Large Suitcases Control -->
                    <div class="col-sm-6">
                        <label for="calcBagRange" class="form-label small fw-bold text-dark mb-1">
                            <i class="bi bi-suitcase2-fill text-primary me-1"></i>Large Suitcases
                        </label>
                        <div class="vsg-stepper-box mb-2">
                            <button type="button" class="vsg-step-btn" data-step="bag" data-delta="-1" aria-label="Decrease suitcases">&minus;</button>
                            <span class="vsg-step-val" id="calcBagVal">6</span>
                            <button type="button" class="vsg-step-btn" data-step="bag" data-delta="1" aria-label="Increase suitcases">+</button>
                        </div>
                        <input type="range" id="calcBagRange" class="vsg-range" min="0" max="28" value="6">
                        <div class="d-flex justify-content-between text-muted" style="font-size:0.7rem;">
                            <span>0 Bags</span><span>14 Bags</span><span>28 Bags</span>
                        </div>
                    </div>

                    <!-- Luggage Style -->
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="bi bi-luggage-fill text-primary me-1"></i>Luggage &amp; Extra Gear
                        </label>
                        <div class="vsg-pill-group" data-pill-group="luggageType">
                            <button type="button" class="vsg-opt-pill" data-value="light">Light Backpacks</button>
                            <button type="button" class="vsg-opt-pill active" data-value="normal">Standard Suitcases</button>
                            <button type="button" class="vsg-opt-pill" data-value="heavy">Airport / Wedding / Bulky Gear</button>
                        </div>
                    </div>

                    <!-- Comfort Preference -->
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="bi bi-stars text-primary me-1"></i>Comfort Priority
                        </label>
                        <div class="vsg-pill-group" data-pill-group="style">
                            <button type="button" class="vsg-opt-pill active" data-value="balanced">Balanced Value</button>
                            <button type="button" class="vsg-opt-pill" data-value="luxury">Luxury / VIP (Urbania / SUV)</button>
                            <button type="button" class="vsg-opt-pill" data-value="space">Extra Cabin &amp; Aisle Space</button>
                        </div>
                    </div>

                    <!-- Trip Purpose -->
                    <div class="col-12">
                        <label for="calcTripSelect" class="form-label small fw-bold text-dark mb-1">
                            <i class="bi bi-signpost-2-fill text-primary me-1"></i>Trip Type
                        </label>
                        <select id="calcTripSelect" class="form-select form-select-sm">
                            <option value="Family Holiday">Family Holiday</option>
                            <option value="Pilgrimage / Religious Tour">Pilgrimage / Religious Tour (Ujjain / Khatu Shyam / Char Dham)</option>
                            <option value="Airport Transfer">Airport Pickup / Drop (IDR / International Bags)</option>
                            <option value="Wedding / Baraat">Wedding / Baraat &amp; Guest Transfers</option>
                            <option value="Corporate / VIP">Corporate Executive / Conference Tour</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Right: Live Recommendation Panel -->
            <div class="col-lg-6 vsg-result-panel">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="vsg-rec-badge" id="calcRecTag">
                            <i class="bi bi-check-circle-fill"></i>Recommended Vehicle
                        </span>
                        <span class="small text-muted fw-semibold" id="calcRecConfig">1x1 VIP Luxury (7&ndash;16 Pax)</span>
                    </div>

                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-sm-5">
                            <div class="vsg-rec-img-box">
                                <img id="calcRecImg"
                                     src="/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg"
                                     alt="Recommended Vehicle">
                            </div>
                            <div class="text-center text-muted mt-1" style="font-size:0.65rem;">This image is for illustration purpose only</div>
                        </div>
                        <div class="col-sm-7">
                            <h4 class="h4 fw-bold text-dark mb-1" id="calcRecName">Force Urbania Maharaja</h4>
                            <p class="small text-secondary mb-2" id="calcRecReason">
                                Ideal for 8 passengers with 6 suitcases &mdash; offers wide reclining captain seats and a quiet monocoque ride with spare cabin room.
                            </p>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="vsg-metric-chip">
                                        <small class="text-muted d-block" style="font-size:0.68rem;">Seat Fit</small>
                                        <strong class="small text-dark" id="calcSeatFit">8 / 12–16 Seats</strong>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="vsg-metric-chip">
                                        <small class="text-muted d-block" style="font-size:0.68rem;">Luggage Fit</small>
                                        <strong class="small text-success" id="calcBagFit">Comfortable Fit</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="vsg-alt-box small mb-3" id="calcAltBox">
                        <i class="bi bi-arrow-left-right text-primary me-1"></i>
                        <strong>Alternative Option:</strong>
                        <a href="/fleet/14-seater-tempo-traveller" id="calcAltLink" class="fw-semibold text-decoration-none">14+1 Seater Tempo Traveller</a>
                        <span class="text-muted" id="calcAltNote"> &mdash; Great budget-friendly group option if you prefer a classic Tempo Traveller.</span>
                    </div>
                </div>

                <div class="row g-2 pt-2 border-top">
                    <div class="col-sm-4">
                        <a href="/fleet/force-urbania-maharaja" id="calcViewBtn" class="btn btn-outline-primary btn-sm w-100 fw-semibold py-2">
                            <i class="bi bi-eye me-1"></i>View Vehicle
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="tel:<?= htmlspecialchars($guidePrimaryPhone) ?>" class="btn btn-call btn-sm w-100 fw-semibold py-2" data-log-call="1">
                            <i class="bi bi-telephone-fill me-1"></i>Call Desk
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="<?= htmlspecialchars($guideWaUrl) ?>" id="calcWaBtn" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm w-100 fw-semibold py-2" data-log-whatsapp="1">
                            <i class="bi bi-whatsapp me-1"></i>Get Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. QUICK ANSWER TABLE BY PASSENGER COUNT -->
    <div class="vsg-matrix-card bg-white mb-4">
        <div class="p-3 p-md-4 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
            <div>
                <h3 class="h5 fw-bold mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Quick Answer: Our 7 Fleet Vehicles at a Glance</h3>
                <small class="text-muted">Compare passenger seating, configurations, and best use cases across our 7 active fleet vehicles.</small>
            </div>
            <a href="<?= htmlspecialchars($guideWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-whatsapp">
                <i class="bi bi-whatsapp me-1"></i>Ask Our Team
            </a>
        </div>
        <div class="table-responsive">
            <table class="table vsg-matrix-table mb-0 small">
                <thead>
                    <tr>
                        <th>Group Size</th>
                        <th>Recommended Vehicle</th>
                        <th>Passenger Configuration</th>
                        <th>Best For</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="vsg-group-pill">1&ndash;6 Guests</span></td>
                        <td><a href="/fleet/toyota-fortuner" class="fw-bold text-dark text-decoration-none">Toyota Fortuner</a></td>
                        <td><span class="vsg-config-pill">Up to 6 Passengers + 1 Driver</span></td>
                        <td class="text-secondary">Premium family travel, VIP arrivals, weddings &amp; business trips</td>
                        <td class="text-end"><a href="/fleet/toyota-fortuner" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">4&ndash;7 Guests</span></td>
                        <td><a href="/fleet/innova-crysta" class="fw-bold text-dark text-decoration-none">Innova Crysta</a></td>
                        <td><span class="vsg-config-pill">7 Passengers + 1 Driver*</span></td>
                        <td class="text-secondary">Family holidays, airport transfers, outstation &amp; business travel</td>
                        <td class="text-end"><a href="/fleet/innova-crysta" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">7&ndash;16 Guests</span></td>
                        <td><a href="/fleet/force-urbania-maharaja" class="fw-bold text-dark text-decoration-none">Force Urbania Maharaja</a></td>
                        <td><span class="vsg-config-pill is-vip"><i class="bi bi-star-fill me-1"></i>1x1 VIP Luxury Cabin (7&ndash;16 Pax)</span></td>
                        <td class="text-secondary">VIP family holidays, Rajasthan tours, pilgrimages &amp; executive travel</td>
                        <td class="text-end"><a href="/fleet/force-urbania-maharaja" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">10&ndash;14 Guests</span></td>
                        <td><a href="/fleet/14-seater-tempo-traveller" class="fw-bold text-dark text-decoration-none">14+1 Seater Tempo Traveller</a></td>
                        <td><span class="vsg-config-pill">14 Passengers + 1 Driver (14+1)</span></td>
                        <td class="text-secondary">Family groups, Ujjain/Omkareshwar pilgrimages &amp; Jaipur tours</td>
                        <td class="text-end"><a href="/fleet/14-seater-tempo-traveller" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">14&ndash;16 Guests</span></td>
                        <td><a href="/fleet/force-urbania-16-seater" class="fw-bold text-dark text-decoration-none">Force Urbania 16+1</a></td>
                        <td><span class="vsg-config-pill">16 Passengers + 1 Driver (16+1)</span></td>
                        <td class="text-secondary">Monocoque comfort, corporate tours, family vacations &amp; Rajasthan circuits</td>
                        <td class="text-end"><a href="/fleet/force-urbania-16-seater" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">15&ndash;17 Guests</span></td>
                        <td><a href="/fleet/16-seater-tempo-traveller" class="fw-bold text-dark text-decoration-none">17+1 Seater Tempo Traveller</a></td>
                        <td><span class="vsg-config-pill">17 Passengers + 1 Driver (17+1)</span></td>
                        <td class="text-secondary">Weddings, group tours, Mathura/Agra circuits &amp; larger families</td>
                        <td class="text-end"><a href="/fleet/16-seater-tempo-traveller" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                    <tr>
                        <td><span class="vsg-group-pill">17&ndash;25 Guests</span></td>
                        <td><a href="/fleet/25-seater-tempo-traveller" class="fw-bold text-dark text-decoration-none">25+1 Seater Tempo Traveller</a></td>
                        <td><span class="vsg-config-pill">25 Passengers + 1 Driver (25+1)</span></td>
                        <td class="text-secondary">Large family groups, wedding baraats, sangat &amp; all-India yatras</td>
                        <td class="text-end"><a href="/fleet/25-seater-tempo-traveller" class="btn btn-outline-primary vsg-view-btn">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="bg-light py-2 px-3 small text-muted border-top">
            <i class="bi bi-info-circle-fill text-primary me-1"></i>
            <strong>Simple Rule:</strong> 7 guests with small backpacks fit smoothly in an Innova Crysta, while 7 guests with large suitcases travel more comfortably in a Force Urbania Maharaja. *Exact Innova Crysta captain/bench variant is confirmed on booking.
        </div>
    </div>

    <!-- 3. LUGGAGE GUIDE & REAL EXAMPLES -->
    <div class="row g-4 mb-4 align-items-stretch">
        <div class="col-lg-6">
            <div class="card border border-light-subtle shadow-sm h-100 p-4 rounded-4 d-flex flex-column">
                <h3 class="h5 fw-bold mb-2"><i class="bi bi-suitcase2-fill text-primary me-2"></i>Don't Forget the Luggage</h3>
                <p class="text-muted small mb-3">Why seat count alone isn't enough: suitcases, wedding gift boxes, prams and winter bags take real space.</p>

                <div class="d-flex flex-column gap-2 small flex-grow-1 justify-content-between">
                    <div class="p-3 rounded-3 bg-light border d-flex gap-2 align-items-start">
                        <i class="bi bi-check2-circle text-success fs-6 mt-1"></i>
                        <span><strong>6 guests + heavy luggage:</strong> Innova Crysta or Force Urbania Maharaja avoids squeezing bags into an SUV boot.</span>
                    </div>
                    <div class="p-3 rounded-3 bg-light border d-flex gap-2 align-items-start">
                        <i class="bi bi-check2-circle text-success fs-6 mt-1"></i>
                        <span><strong>10 guests + small backpacks:</strong> 14+1 Seater Tempo Traveller fits easily and economically.</span>
                    </div>
                    <div class="p-3 rounded-3 bg-light border d-flex gap-2 align-items-start">
                        <i class="bi bi-check2-circle text-success fs-6 mt-1"></i>
                        <span><strong>10&ndash;16 guests + large suitcases:</strong> Force Urbania Maharaja, Force Urbania 16+1 or 17+1 Seater Tempo Traveller keeps aisles clear.</span>
                    </div>
                    <div class="p-3 rounded-3 bg-light border d-flex gap-2 align-items-start">
                        <i class="bi bi-check2-circle text-success fs-6 mt-1"></i>
                        <span><strong>18&ndash;25 guests + tour bags:</strong> 25+1 Seater Tempo Traveller gives overhead bays plus a separate luggage boot &amp; carrier.</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border border-light-subtle shadow-sm h-100 overflow-hidden rounded-4 d-flex flex-column">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h3 class="h5 fw-bold mb-0"><i class="bi bi-luggage-fill text-primary me-2"></i>A Simple Luggage Guide</h3>
                </div>
                <div class="bg-white small vsg-luggage-list">
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">Small bags / backpacks</span>
                        <span class="vsg-luggage-tag bg-light text-secondary border">Standard seat capacity fits</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">One suitcase per guest</span>
                        <span class="vsg-luggage-tag bg-primary-subtle text-primary border">Keep spare seats / carrier</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">Large family suitcases</span>
                        <span class="vsg-luggage-tag bg-warning-subtle text-dark border">Step up 1 vehicle tier</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">International airport pickup</span>
                        <span class="vsg-luggage-tag bg-primary-subtle text-primary border">Allow extra luggage room</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">Wedding luggage / gift boxes</span>
                        <span class="vsg-luggage-tag bg-warning-subtle text-dark border">Share count before booking</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">Pram / wheelchair / gear</span>
                        <span class="vsg-luggage-tag bg-light text-secondary border">Inform dispatch in advance</span>
                    </div>
                    <div class="vsg-luggage-row">
                        <span class="fw-semibold text-dark">Pilgrimage with bags</span>
                        <span class="vsg-luggage-tag bg-primary-subtle text-primary border">Leave spare aisle comfort</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. BEST CHOICES BY TRIP TYPE (BALANCED 3x2 GRID) -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-4">
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-house-heart-fill"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Family Holidays</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Innova Crysta &rarr; Force Urbania &rarr; Tempo Traveller</div>
                <p class="small text-muted mb-0">Innova Crysta suits small families; larger families enjoy travelling together in Urbania or Tempo Traveller.</p>
            </div>
        </div>
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-airplane-fill"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Airport Transfers</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Innova Crysta &rarr; Force Urbania &rarr; Tempo Traveller</div>
                <p class="small text-muted mb-0">Airport arrivals carry multiple large bags &mdash; avoid selecting strictly by passenger seat count alone.</p>
            </div>
        </div>
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-brightness-high-fill"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Pilgrimage &amp; Yatras</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Force Urbania &rarr; 14+1 / 17+1 / 25+1 Traveller</div>
                <p class="small text-muted mb-0">Ujjain, Omkareshwar, Khatu Shyam Ji, Sanwaliya Seth, Haridwar or Vaishno Devi tours stay relaxed together.</p>
            </div>
        </div>
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-gem"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Weddings &amp; Baraat</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Fortuner / Force Urbania &rarr; 14+1 / 17+1 / 25+1</div>
                <p class="small text-muted mb-0">Wedding groups travel with outfits, gift boxes and guest bags &mdash; always leave spare seat capacity.</p>
            </div>
        </div>
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-briefcase-fill"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Corporate Groups</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Fortuner &rarr; Crysta &rarr; Urbania &rarr; Traveller</div>
                <p class="small text-muted mb-0">Fortuner or Crysta for senior guests; Urbania Maharaja, Urbania 16+1 or Tempo Travellers for team offsites.</p>
            </div>
        </div>
        <div class="col">
            <div class="vsg-trip-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="vsg-trip-icon"><i class="bi bi-compass-fill"></i></span>
                    <h4 class="h6 fw-bold text-dark mb-0">For Outstation Road Trips</h4>
                </div>
                <div class="small fw-semibold mb-1 text-primary">Urbania Maharaja / 16+1 &rarr; 14+1 / 17+1 / 25+1</div>
                <p class="small text-muted mb-0">Multi-day Jaipur, Udaipur, Pachmarhi &amp; Gujarat circuits benefit from monocoque suspension and individual AC.</p>
            </div>
        </div>
    </div>

    <!-- 5. NEED HELP CHOOSING? CHECKLIST CTA -->
    <div class="vsg-cta-banner shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h3 class="h4 fw-bold mb-2">Need Help Choosing? Share Your Trip Details</h3>
                <p class="text-white-50 small mb-3">
                    The best vehicle isn't always the biggest &mdash; it's the right balance of seats, luggage room, comfort and value. Tell us:
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>Passengers</span>
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>Large Suitcases</span>
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>Small Bags</span>
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>Travel Date(s)</span>
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>Pickup &amp; Destination</span>
                    <span class="vsg-check-pill"><i class="bi bi-check2 text-warning"></i>One-Way or Round Trip</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="d-grid gap-2">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <a href="tel:<?= htmlspecialchars($guidePrimaryPhone) ?>" class="btn btn-light text-primary fw-bold w-100" data-log-call="1">
                                <i class="bi bi-telephone-fill me-1"></i><?= htmlspecialchars($guidePrimaryPhone) ?>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="tel:<?= htmlspecialchars($guideAltPhone) ?>" class="btn btn-outline-light fw-semibold w-100" data-log-call="1">
                                <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($guideAltPhone) ?>
                            </a>
                        </div>
                    </div>
                    <a href="<?= htmlspecialchars($guideWaUrl) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp fw-bold w-100" data-log-whatsapp="1">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp Us Your Group Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var waBase = <?= json_encode('https://wa.me/' . $guideWa . '?text=') ?>;
    var fleetCatalog = {
        fortuner: {
            name: 'Toyota Fortuner',
            slug: '/fleet/toyota-fortuner',
            img: '/assets/images/vehicles/fortuner.png',
            studio: true,
            config: 'Up to 6 Passengers + 1 Driver',
            maxPax: 6,
            maxBags: 5
        },
        crysta: {
            name: 'Innova Crysta',
            slug: '/fleet/innova-crysta',
            img: '/assets/images/vehicles/innova-crysta.png',
            studio: true,
            config: '7 Passengers + 1 Driver*',
            maxPax: 7,
            maxBags: 6
        },
        maharaja: {
            name: 'Force Urbania Maharaja',
            slug: '/fleet/force-urbania-maharaja',
            img: '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',
            studio: false,
            config: '1x1 VIP Luxury Cabin (7–16 Pax)',
            maxPax: 16,
            maxBags: 15
        },
        tt14: {
            name: '14+1 Seater Tempo Traveller',
            slug: '/fleet/14-seater-tempo-traveller',
            img: '/assets/images/fleet/14-seater/om-traveller-at-mahakaleshwar-temple.jpg',
            studio: false,
            config: '14 Passengers + 1 Driver (14+1)',
            maxPax: 14,
            maxBags: 15
        },
        urbania16: {
            name: 'Force Urbania 16+1',
            slug: '/fleet/force-urbania-16-seater',
            img: '/assets/images/vehicles/urbania.png',
            studio: true,
            config: '16 Passengers + 1 Driver (16+1)',
            maxPax: 16,
            maxBags: 16
        },
        tt17: {
            name: '17+1 Seater Tempo Traveller',
            slug: '/fleet/16-seater-tempo-traveller',
            img: '/assets/images/fleet/16-seater/buland-darwaza-traveller-adventure.jpg',
            studio: false,
            config: '17 Passengers + 1 Driver (17+1)',
            maxPax: 17,
            maxBags: 19
        },
        tt25: {
            name: '25+1 Seater Tempo Traveller',
            slug: '/fleet/25-seater-tempo-traveller',
            img: '/assets/images/fleet/25-seater/ladakh-journey-with-om-traveller.jpg',
            studio: false,
            config: '25 Passengers + 1 Driver (25+1)',
            maxPax: 25,
            maxBags: 28
        }
    };

    var state = { pax: 8, bags: 6, luggageType: 'normal', style: 'balanced', trip: 'Family Holiday' };

    var paxRange = document.getElementById('calcPaxRange');
    var bagRange = document.getElementById('calcBagRange');
    var paxVal   = document.getElementById('calcPaxVal');
    var bagVal   = document.getElementById('calcBagVal');
    var tripSel  = document.getElementById('calcTripSelect');
    if (!paxRange || !bagRange) return;

    function recommend() {
        var p = state.pax;
        var b = state.bags;
        var effectiveBags = state.luggageType === 'heavy' ? Math.ceil(b * 1.35) + 2 : (state.luggageType === 'light' ? Math.max(0, b - 2) : b);
        var primaryKey = 'maharaja';
        var altKey     = 'tt14';
        var reason     = '';
        var altNote    = '';

        if (p <= 4 && effectiveBags <= 4 && state.style === 'luxury' && state.trip !== 'Airport Transfer') {
            primaryKey = 'fortuner';
            altKey = 'crysta';
            reason = 'Ideal flagship SUV for ' + p + ' passengers with ' + b + ' suitcase(s) wanting VIP presence and executive comfort.';
            altNote = 'Need extra boot room or airport bags? Innova Crysta gives a wider rear luggage bay.';
        } else if (p <= 6 && effectiveBags <= 4 && (state.trip === 'Corporate / VIP' || state.trip === 'Wedding / Baraat') && state.style !== 'space') {
            primaryKey = state.style === 'luxury' ? 'fortuner' : 'crysta';
            altKey = primaryKey === 'fortuner' ? 'crysta' : 'maharaja';
            reason = 'Great fit for ' + p + ' guests with moderate bags. Clean executive cabin with quick city and highway handling.';
            altNote = 'Want walk-around cabin height? Upgrade to Force Urbania Maharaja.';
        } else if (p <= 7 && effectiveBags <= 5 && state.style !== 'luxury' && state.style !== 'space') {
            primaryKey = 'crysta';
            altKey = 'maharaja';
            reason = 'Balanced comfort for ' + p + ' guests with ' + b + ' bag(s). Easy highway cruising without stepping up to a van.';
            altNote = 'Carrying oversized suitcases? Step up to Force Urbania Maharaja so every passenger sits comfortably.';
        } else if (p <= 7 && (effectiveBags > 5 || state.style === 'luxury' || state.style === 'space')) {
            primaryKey = 'maharaja';
            altKey = 'crysta';
            reason = 'With ' + p + ' guests and ' + b + ' large suitcase(s) (' + state.luggageType + ' load), Force Urbania Maharaja prevents crowding and keeps luggage easy.';
            altNote = 'If travelling light with backpacks, Innova Crysta is a compact alternative.';
        } else if (p <= 12 && (state.style === 'luxury' || state.style === 'space' || state.trip === 'Corporate / VIP' || state.trip === 'Wedding / Baraat')) {
            primaryKey = 'maharaja';
            altKey = effectiveBags > 12 ? 'urbania16' : 'tt14';
            reason = '1x1 captain recliners and a quiet monocoque cabin give your ' + p + ' guests lounge-like comfort on long routes.';
            altNote = effectiveBags > 12 ? 'Extra suitcase room? Choose Force Urbania 16+1.' : 'Looking for a value group Traveller? Consider 14+1 Seater Tempo Traveller.';
        } else if (p <= 14 && effectiveBags <= 14 && state.style === 'balanced') {
            primaryKey = 'tt14';
            altKey = 'maharaja';
            reason = 'Practical, well-priced fit for ' + p + ' passengers with ' + b + ' bag(s), overhead storage and rooftop carrier.';
            altNote = 'Prefer 1x1 VIP recliners & lower cabin noise? Choose Force Urbania Maharaja.';
        } else if (p <= 16 && (state.style === 'luxury' || state.style === 'space' || p <= 16 && effectiveBags <= 16 && state.trip !== 'Wedding / Baraat')) {
            primaryKey = (p <= 12 && state.style === 'luxury') ? 'maharaja' : 'urbania16';
            altKey = 'tt17';
            reason = 'Force Urbania 16+1 pairs full 16-guest 2+1 factory seating with quiet monocoque suspension and strong roof AC.';
            altNote = 'Want 17 seats + rooftop carrier? 17+1 Seater Tempo Traveller gives 1 extra passenger seat.';
        } else if (p <= 17 && effectiveBags <= 19) {
            primaryKey = 'tt17';
            altKey = effectiveBags >= 17 ? 'tt25' : 'urbania16';
            reason = '17+1 Seater Tempo Traveller keeps ' + p + ' guests + luggage moving together with overhead racks and rooftop carrier.';
            altNote = effectiveBags >= 17 ? 'Carrying heavy wedding boxes? Step up to 25+1 Seater Tempo Traveller.' : 'Up to 16 guests? Force Urbania 16+1 offers monocoque cabin comfort.';
        } else {
            primaryKey = 'tt25';
            altKey = 'tt17';
            reason = 'Best single-vehicle choice for ' + p + ' passengers and ' + b + ' large suitcase(s) — wide coach aisle, overhead bays and separate luggage boot.';
            altNote = 'If group size trims to 17 with lighter luggage, 17+1 Seater Tempo Traveller also works.';
        }

        var v = fleetCatalog[primaryKey];
        var alt = fleetCatalog[altKey];

        document.getElementById('calcRecName').textContent   = v.name;
        document.getElementById('calcRecConfig').textContent = v.config;
        document.getElementById('calcRecReason').textContent = reason;

        var imgEl = document.getElementById('calcRecImg');
        imgEl.src = v.img;
        imgEl.alt = v.name;
        imgEl.className = v.studio ? 'is-studio' : '';

        document.getElementById('calcSeatFit').textContent = p + ' / ' + v.maxPax + ' Pax Cap';
        var bagStatus = document.getElementById('calcBagFit');
        if (effectiveBags <= Math.floor(v.maxBags * 0.75)) {
            bagStatus.textContent = 'Generous Room';
            bagStatus.className = 'small text-success';
        } else if (effectiveBags <= v.maxBags) {
            bagStatus.textContent = 'Good Fit (Carrier/Boot)';
            bagStatus.className = 'small text-primary';
        } else {
            bagStatus.textContent = 'Tight — Call Dispatch';
            bagStatus.className = 'small text-warning';
        }

        document.getElementById('calcViewBtn').href = v.slug;
        document.getElementById('calcAltLink').href = alt.slug;
        document.getElementById('calcAltLink').textContent = alt.name;
        document.getElementById('calcAltNote').textContent = ' — ' + altNote;

        var waText = 'Hello OM Trip and Travels, I used the Vehicle Calculator on omtripandtravels.com:\n'
            + '• Passengers: ' + p + '\n'
            + '• Large Suitcases: ' + b + ' (' + state.luggageType + ')\n'
            + '• Trip Type: ' + state.trip + '\n'
            + '• Matched Vehicle: ' + v.name + '\nPlease share availability & fare.';
        document.getElementById('calcWaBtn').href = waBase + encodeURIComponent(waText);
    }

    function syncInputs() {
        paxRange.value = state.pax;
        bagRange.value = state.bags;
        paxVal.textContent = state.pax;
        bagVal.textContent = state.bags;
        recommend();
    }

    paxRange.addEventListener('input', function () { state.pax = parseInt(this.value, 10) || 1; syncInputs(); });
    bagRange.addEventListener('input', function () { state.bags = parseInt(this.value, 10) || 0; syncInputs(); });
    tripSel.addEventListener('change', function () { state.trip = this.value; recommend(); });

    document.querySelectorAll('.vsg-step-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var kind = this.getAttribute('data-step');
            var delta = parseInt(this.getAttribute('data-delta'), 10);
            if (kind === 'pax') state.pax = Math.min(25, Math.max(1, state.pax + delta));
            if (kind === 'bag') state.bags = Math.min(28, Math.max(0, state.bags + delta));
            syncInputs();
        });
    });

    document.querySelectorAll('[data-pill-group]').forEach(function (group) {
        var key = group.getAttribute('data-pill-group');
        group.querySelectorAll('.vsg-opt-pill').forEach(function (pill) {
            pill.addEventListener('click', function () {
                group.querySelectorAll('.vsg-opt-pill').forEach(function (p) { p.classList.remove('active'); });
                this.classList.add('active');
                state[key] = this.getAttribute('data-value');
                recommend();
            });
        });
    });

    recommend();
});
</script>
