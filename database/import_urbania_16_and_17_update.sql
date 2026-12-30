-- =============================================================================
-- OM Trip and Travels — Standalone Vehicle Update & Urbania 16+1 Import SQL
-- 1) Updates 16+1 Seater Tempo Traveller -> 17+1 Seater Tempo Traveller (17 seats)
-- 2) Inserts/updates Force Urbania 16+1 (Urbania category) with 5 original photos
-- Target : MySQL 5.7+ / 8.0+ / MariaDB (Hostinger phpMyAdmin safe)
-- =============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

SET @urb_cat_id := (SELECT `id` FROM `vehicle_categories` WHERE `slug` = 'urbania' LIMIT 1);

-- 1. Update 16+1 Seater Tempo Traveller -> 17+1 Seater Tempo Traveller
UPDATE `vehicles`
SET `name` = '17+1 Seater Tempo Traveller',
    `seats` = 17,
    `luggage_capacity` = '17-19 Suitcases + Carrier',
    `short_description` = '17+1 Seater High-Roof Tempo Traveller with overhead luggage racks, reclining seats and individual AC cooling.',
    `description` = '<p>Ideal for mid-sized families, wedding guest transfers, and group tours of up to 17 passengers heading to Mathura, Agra, Statue of Unity, Bhedaghat or Rajasthan. Overhead storage racks keep aisle clutter-free on long highways.</p>',
    `features` = '["17+1 Reclining Seats","High-Roof Cabin","Individual AC Vents","Overhead Storage","Premium Audio System","GPS Tracked"]',
    `sort_order` = 4,
    `meta_title` = '17+1 Seater Tempo Traveller on Rent in Indore | OM Trip and Travels',
    `meta_description` = 'Hire 17+1 Seater AC Tempo Traveller in Indore for group tours, college trips, weddings and all-India highway travel.',
    `updated_at` = NOW()
WHERE `slug` = '16-seater-tempo-traveller';

-- 2. Insert or update Force Urbania 16+1 (Original Factory Photos)
INSERT INTO `vehicles` (
    `category_id`, `name`, `slug`, `short_description`, `description`,
    `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`,
    `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`,
    `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`
) VALUES (
    @urb_cat_id,
    'Force Urbania 16+1',
    'force-urbania-16-seater',
    '16+1 Seater white Force Urbania with factory 2+1 reclining seats, monocoque quiet suspension, triple roof AC vents and ABS disc brakes.',
    '<p>Book our white <strong>Force Urbania 16+1 (16 Passengers + 1 Driver)</strong> featuring Force Motors'' factory-built wide-body monocoque cabin. Designed with comfortable 2+1 high-back reclining seats, sealed panoramic windows, individual reading lamps and USB charging ports at every row, it bridges premium comfort and full 16-guest capacity cleanly.</p><ul><li><strong>Engine &amp; Ride:</strong> 2,596 cc FM2.6CR common-rail diesel (114 bhp, 350 Nm torque) with independent front suspension for car-like highway stability.</li><li><strong>Safety:</strong> All-wheel disc brakes with ABS &amp; EBD, dual front airbags, 3-point ELR seatbelts and reverse parking camera/sensors.</li><li><strong>Cooling &amp; Storage:</strong> Roof-mounted triple-zone AC louvers, overhead luggage bays and dedicated rear boot space.</li></ul>',
    16,
    '16 Suitcases + Wide Rear & Overhead Storage',
    1,
    '["16+1 Reclining Seats","Monocoque Quiet Cabin","Roof AC + Individual Vents","ABS + EBD & 4-Wheel Disc","USB Charging at Rows","Panoramic Sealed Glass"]',
    '["16-Guest Family Holidays","Corporate Executive Offsites","Airport Group Transfers","Rajasthan & MP Pilgrimages"]',
    NULL,
    'On Request — Best Price Guaranteed',
    '/assets/images/vehicles/urbania.png',
    1, 2, 1,
    'Force Urbania 16+1 Seater on Rent in Indore | OM Trip and Travels',
    'Rent white Force Urbania 16+1 Seater in Indore with factory 2+1 reclining seats, quiet monocoque cabin, individual AC vents and USB ports for outstation tours.',
    '/assets/images/vehicles/urbania.png',
    NOW(), NOW()
)
ON DUPLICATE KEY UPDATE
    `category_id` = VALUES(`category_id`), `name` = VALUES(`name`),
    `short_description` = VALUES(`short_description`), `description` = VALUES(`description`),
    `seats` = VALUES(`seats`), `luggage_capacity` = VALUES(`luggage_capacity`),
    `features` = VALUES(`features`), `ideal_for` = VALUES(`ideal_for`),
    `primary_image` = VALUES(`primary_image`), `is_featured` = 1,
    `sort_order` = VALUES(`sort_order`), `is_active` = 1,
    `meta_title` = VALUES(`meta_title`), `meta_description` = VALUES(`meta_description`),
    `og_image` = VALUES(`og_image`), `updated_at` = NOW();

SET @urb16_id := (SELECT `id` FROM `vehicles` WHERE `slug` = 'force-urbania-16-seater' LIMIT 1);
DELETE FROM `vehicle_images` WHERE `vehicle_id` = @urb16_id;
INSERT INTO `vehicle_images` (`vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES
(@urb16_id, '/assets/images/vehicles/urbania.png',           'Force Urbania 16+1 White Studio Exterior', 1, 1, NOW()),
(@urb16_id, '/assets/images/vehicles/urbania-scenic.png',    'Force Urbania 16+1 Long Wheelbase Side Profile', 2, 0, NOW()),
(@urb16_id, '/assets/images/vehicles/urbania-interior.png',  'Force Urbania 16+1 Factory 2+1 Cabin Interior', 3, 0, NOW()),
(@urb16_id, '/assets/images/vehicles/urbania-seats.png',     'Force Urbania 16+1 Reclining Passenger Seats', 4, 0, NOW()),
(@urb16_id, '/assets/images/vehicles/urbania-dashboard.png', 'Force Urbania 16+1 Cockpit & Force Dashboard', 5, 0, NOW());

-- 3. Sync FAQ #2
UPDATE `faqs`
SET `answer` = 'Yes. Every Force Urbania Maharaja, Force Urbania 16+1, Tempo Traveller (14+1, 17+1, 25+1), Innova Crysta and Fortuner in our fleet comes with working front and rear AC.'
WHERE `id` = 2;

COMMIT;
