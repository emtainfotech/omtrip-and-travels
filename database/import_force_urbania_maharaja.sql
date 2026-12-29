-- =============================================================================
-- OM Trip and Travels — Standalone Vehicle Import SQL
-- Vehicle: Force Urbania Maharaja (Category: Urbania) + 8 Images + Gallery Items
-- Target : MySQL 5.7+ / 8.0+ / MariaDB (Hostinger phpMyAdmin safe)
-- Note   : Safe & idempotent — adds/updates ONLY Force Urbania Maharaja without
--          overwriting or deleting your other vehicles.
-- =============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- 1. Ensure 'Urbania' category exists and is active
INSERT INTO `vehicle_categories` (`name`, `slug`, `description`, `icon`, `sort_order`, `is_active`, `created_at`)
VALUES ('Urbania', 'urbania', 'Luxury Force Urbania vans for VIP family trips, pilgrimages and executive tours.', 'bi-bus-front-fill', 1, 1, NOW())
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active` = 1;

SET @urbania_cat_id := (SELECT `id` FROM `vehicle_categories` WHERE `slug` = 'urbania' LIMIT 1);

-- 2. Insert or update Force Urbania Maharaja vehicle record
INSERT INTO `vehicles` (
    `category_id`,
    `name`,
    `slug`,
    `short_description`,
    `description`,
    `seats`,
    `luggage_capacity`,
    `has_ac`,
    `features`,
    `ideal_for`,
    `starting_price`,
    `price_note`,
    `primary_image`,
    `is_featured`,
    `sort_order`,
    `is_active`,
    `meta_title`,
    `meta_description`,
    `og_image`,
    `created_at`,
    `updated_at`
) VALUES (
    @urbania_cat_id,
    'Force Urbania Maharaja',
    'force-urbania-maharaja',
    'Luxury 1x1 captain-seat Force Urbania Maharaja (7 to 16 pax config) with quiet monocoque cabin, roof-mounted individual AC vents and USB ports.',
    '<p>The Force Urbania Maharaja steps up from standard SUVs and Tempo Travellers when your group wants lounge-style cabin space, quiet highway cruising, and individual reclining captain seats. Built on Force Motors'' modern monocoque platform powered by the 2,596 cc FM2.6CR diesel engine (114 bhp, 350 Nm torque), it climbs ghat roads smoothly while keeping noise and vibration low.</p><ul><li><strong>Flexible Seating (7 to 16 Guests):</strong> Wide 1x1 Maharaja pushback recliners with armrests, calf comfort and clear aisle walk-through.</li><li><strong>Safety &amp; Ride Quality:</strong> All-wheel disc brakes with ABS &amp; EBD, dual airbags, reverse parking assist, and independent front suspension.</li><li><strong>Cabin Comfort:</strong> High-capacity roof-mounted AC with individual louvers per seat, USB charging ports, warm LED ambient ceiling lighting, privacy curtains and Smart LED TV/music setup.</li></ul><p>Ideal for family holidays, Mahakaleshwar &amp; Omkareshwar pilgrimages, Jaipur/Udaipur heritage tours, weddings and corporate executive movement from Indore.</p>',
    12,
    '12-16 Suitcases + Wide Rear Boot',
    1,
    '["1x1 Maharaja Captain Seats","Roof AC + Individual Vents","Monocoque Quiet Cabin","ABS + EBD & 4-Wheel Disc","USB Charging at Seats","LED Ambient Cabin & TV"]',
    '["VIP Family Holidays","Pilgrimages (Ujjain / Rajasthan)","Weddings & Baraat Guests","Corporate Executive Tours"]',
    NULL,
    'On Request — Best Price Guaranteed',
    '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',
    1,
    1,
    1,
    'Force Urbania Maharaja Luxury Van on Rent in Indore | OM Trip and Travels',
    'Hire Force Urbania Maharaja (7 to 16 pax 1x1 VIP cabin) in Indore with monocoque ride, individual AC vents and experienced driver for Ujjain, Rajasthan and wedding tours.',
    '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    `category_id`       = VALUES(`category_id`),
    `name`              = VALUES(`name`),
    `short_description` = VALUES(`short_description`),
    `description`       = VALUES(`description`),
    `seats`             = VALUES(`seats`),
    `luggage_capacity`  = VALUES(`luggage_capacity`),
    `has_ac`            = VALUES(`has_ac`),
    `features`          = VALUES(`features`),
    `ideal_for`         = VALUES(`ideal_for`),
    `price_note`        = VALUES(`price_note`),
    `primary_image`     = VALUES(`primary_image`),
    `is_featured`       = 1,
    `sort_order`        = VALUES(`sort_order`),
    `is_active`         = 1,
    `meta_title`        = VALUES(`meta_title`),
    `meta_description`  = VALUES(`meta_description`),
    `og_image`          = VALUES(`og_image`),
    `updated_at`        = NOW();

SET @veh_id := (SELECT `id` FROM `vehicles` WHERE `slug` = 'force-urbania-maharaja' LIMIT 1);

-- 3. Replace gallery images ONLY for Force Urbania Maharaja
DELETE FROM `vehicle_images` WHERE `vehicle_id` = @veh_id;

INSERT INTO `vehicle_images` (`vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES
(@veh_id, '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg',     'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain',              1, 1, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/jaipur-sunset-urbania-by-hawa-mahal.jpg',          'Force Urbania Maharaja at Hawa Mahal Jaipur',                          2, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/sunset-urbania-by-udaipur-lake.jpg',               'Force Urbania Maharaja by Udaipur Lake Pichola',                       3, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/omkareshwar-sunset-urbania-van.jpg',               'Force Urbania Maharaja at Omkareshwar Narmada Ghat',                   4, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/urbania-van-at-sanchi-stupa.jpg',                  'Force Urbania Maharaja at Sanchi Stupa',                               5, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/luxury-urbania-maharaja-van-interior.jpg',         'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin',          6, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/luxury-minibus-interior-with-om-branding.jpg',     'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding',        7, 0, NOW()),
(@veh_id, '/assets/images/fleet/urbania-maharaja/luxury-van-interior-with-travel-signage.jpg',      'Force Urbania Maharaja Overhead Storage and Individual AC Vents',      8, 0, NOW());

-- 4. Add photos to Photo Gallery (skip if already present)
INSERT INTO `gallery_items` (`title`, `image_path`, `alt_text`, `category`, `sort_order`, `is_active`, `created_at`)
SELECT tmp.`title`, tmp.`image_path`, tmp.`alt_text`, 'Urbania Maharaja', tmp.`sort_order`, 1, NOW()
FROM (
    SELECT 'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain' AS `title`, '/assets/images/fleet/urbania-maharaja/urbania-maharaja-at-mahakaleshwar-temple.jpg' AS `image_path`, 'Force Urbania Maharaja at Mahakaleshwar Temple Ujjain' AS `alt_text`, 5 AS `sort_order`
    UNION ALL SELECT 'Force Urbania Maharaja at Hawa Mahal Jaipur', '/assets/images/fleet/urbania-maharaja/jaipur-sunset-urbania-by-hawa-mahal.jpg', 'Force Urbania Maharaja at Hawa Mahal Jaipur', 6
    UNION ALL SELECT 'Force Urbania Maharaja by Udaipur Lake Pichola', '/assets/images/fleet/urbania-maharaja/sunset-urbania-by-udaipur-lake.jpg', 'Force Urbania Maharaja by Udaipur Lake Pichola', 7
    UNION ALL SELECT 'Force Urbania Maharaja at Omkareshwar Narmada Ghat', '/assets/images/fleet/urbania-maharaja/omkareshwar-sunset-urbania-van.jpg', 'Force Urbania Maharaja at Omkareshwar Narmada Ghat', 8
    UNION ALL SELECT 'Force Urbania Maharaja at Sanchi Stupa', '/assets/images/fleet/urbania-maharaja/urbania-van-at-sanchi-stupa.jpg', 'Force Urbania Maharaja at Sanchi Stupa', 9
    UNION ALL SELECT 'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', '/assets/images/fleet/urbania-maharaja/luxury-urbania-maharaja-van-interior.jpg', 'Force Urbania Maharaja Open Door Luxury Captain Seats Cabin', 10
    UNION ALL SELECT 'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', '/assets/images/fleet/urbania-maharaja/luxury-minibus-interior-with-om-branding.jpg', 'Force Urbania Maharaja 1x1 Recliner Interior with OM Branding', 11
    UNION ALL SELECT 'Force Urbania Maharaja Overhead Storage and Individual AC Vents', '/assets/images/fleet/urbania-maharaja/luxury-van-interior-with-travel-signage.jpg', 'Force Urbania Maharaja Overhead Storage and Individual AC Vents', 12
) AS tmp
WHERE NOT EXISTS (
    SELECT 1 FROM `gallery_items` gi WHERE gi.`image_path` = tmp.`image_path`
);

COMMIT;
