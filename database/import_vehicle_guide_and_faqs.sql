-- =============================================================================
-- OM Trip and Travels — Incremental Vehicle Selection Guide & FAQ Import SQL
-- Adds 21 Seater (20+1) & 23 Seater (22+1), aligns commercial names/configs
-- (15/17/21/23/26 Seater + Force Urbania Maharaja + Crysta + Fortuner), and
-- updates FAQs with Alt phone format ('/') + Guide Q&As.
-- Target : MySQL 5.7+ / 8.0+ / MariaDB (Hostinger phpMyAdmin safe)
-- =============================================================================

SET NAMES utf8mb4;
START TRANSACTION;

-- 1. Resolve category IDs
SET @tt_cat_id  := (SELECT `id` FROM `vehicle_categories` WHERE `slug` = 'tempo-traveller' LIMIT 1);
SET @suv_cat_id := (SELECT `id` FROM `vehicle_categories` WHERE `slug` = 'suv' LIMIT 1);

-- 2. Sync commercial names & configurations on existing Force Travellers + SUVs
UPDATE `vehicles`
SET `name` = '15 Seater Force Traveller',
    `seats` = 14,
    `short_description` = '14+1 Configuration (14 Passengers + 1 Driver). Practical group Traveller with quilted pushback seats, USB ports and carrier space for 10-14 guests.',
    `sort_order` = 2,
    `meta_title` = '15 Seater Force Traveller (14+1) on Rent in Indore | OM Trip and Travels',
    `updated_at` = NOW()
WHERE `slug` = '14-seater-tempo-traveller';

UPDATE `vehicles`
SET `name` = '17 Seater Force Traveller',
    `seats` = 16,
    `short_description` = '16+1 Configuration (16 Passengers + 1 Driver). High-roof AC Traveller for weddings, pilgrimages and larger family groups of 14-16 guests.',
    `sort_order` = 3,
    `meta_title` = '17 Seater Force Traveller (16+1) on Rent in Indore | OM Trip and Travels',
    `updated_at` = NOW()
WHERE `slug` = '16-seater-tempo-traveller';

UPDATE `vehicles`
SET `name` = '26 Seater Force Traveller',
    `seats` = 25,
    `short_description` = '25+1 Configuration (25 Passengers + 1 Driver). Largest mini-bus style Traveller for 23-25 guests, wedding baraats, sangat and organised tours.',
    `sort_order` = 6,
    `meta_title` = '26 Seater Force Traveller (25+1) & Mini Bus on Rent in Indore | OM Trip and Travels',
    `updated_at` = NOW()
WHERE `slug` = '25-seater-tempo-traveller';

UPDATE `vehicles`
SET `name` = 'Toyota Innova Crysta',
    `seats` = 7,
    `short_description` = '7+1 Configuration* (7 Passengers + 1 Driver, variant confirmed on booking). Versatile premium MPV for 4-7 guests, airport pickups & family road trips.',
    `sort_order` = 7,
    `updated_at` = NOW()
WHERE `slug` = 'innova-crysta';

UPDATE `vehicles`
SET `name` = 'Toyota Fortuner',
    `seats` = 6,
    `short_description` = 'Up to 6 Passengers + 1 Driver (6+1). Best for 1-4 guests (up to 6 pax) wanting flagship SUV comfort, VIP arrivals and executive travel.',
    `sort_order` = 8,
    `updated_at` = NOW()
WHERE `slug` = 'toyota-fortuner';

-- 3. Insert or update 21 Seater Force Traveller (20+1)
INSERT INTO `vehicles` (
    `category_id`, `name`, `slug`, `short_description`, `description`,
    `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`,
    `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`,
    `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`
) VALUES (
    @tt_cat_id,
    '21 Seater Force Traveller',
    '21-seater-force-traveller',
    '20+1 Configuration (20 Passengers + 1 Driver). Designed for 17-20 guests travelling together on multi-day religious tours, weddings or corporate trips.',
    '<p>The <strong>21 Seater Force Traveller (20+1 configuration — 20 Passengers + 1 Driver)</strong> keeps larger families, corporate teams and yatra groups of 17–20 travellers in one vehicle instead of splitting across multiple cars.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 17–20 passengers with moderate luggage on multi-day highway trips.</li><li><strong>Comfort &amp; Storage:</strong> Pushback reclining seats, roof-mounted AC, overhead interior racks and rooftop luggage carrier. If carrying heavy luggage for 20 guests, talk to us for extra luggage planning or upgrading to the 23/26 Seater.</li></ul>',
    20,
    '20 Suitcases + Overhead Racks & Carrier',
    1,
    '["20+1 Passenger Config","High-Roof Wide Body","Roof-Mounted AC","Pushback Seats","Overhead Storage Racks","All-India Tourist Permit"]',
    '["17-20 Guests Large Families","Corporate Group Tours","Multi-Day Religious Tours","Wedding Guest Movement"]',
    NULL,
    'On Request — Best Price Guaranteed',
    '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',
    1, 4, 1,
    '21 Seater Force Traveller (20+1) on Rent in Indore | OM Trip and Travels',
    'Book 21 Seater Force Traveller (20 Passengers + 1 Driver) in Indore for large family holidays, corporate groups and religious tours.',
    '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg',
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

SET @v21_id := (SELECT `id` FROM `vehicles` WHERE `slug` = '21-seater-force-traveller' LIMIT 1);
DELETE FROM `vehicle_images` WHERE `vehicle_id` = @v21_id;
INSERT INTO `vehicle_images` (`vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES
(@v21_id, '/assets/images/fleet/25-seater/mount-abu-lakeside-traveller-adventure.jpg', '21 Seater Force Traveller (20+1) Mount Abu Lakeside Tour', 1, 1, NOW()),
(@v21_id, '/assets/images/fleet/16-seater/statue-of-unity-tempo-traveller-getaway.jpg', '21 Seater Force Traveller (20+1) Outstation Highway Tour', 2, 0, NOW()),
(@v21_id, '/assets/images/fleet/25-seater/nainital-lake-road-traveller-van.jpg', '21 Seater Force Traveller (20+1) Hill Station Group Tour', 3, 0, NOW()),
(@v21_id, '/assets/images/fleet/25-seater/branded-tempo-traveller-interior.jpg', '21 Seater Force Traveller (20+1) Pushback Seating Cabin', 4, 0, NOW()),
(@v21_id, '/assets/images/fleet/16-seater/luxury-tempo-traveller-interior.jpg', '21 Seater Force Traveller (20+1) OM Trip and Travels Interior', 5, 0, NOW()),
(@v21_id, '/assets/images/vehicles/tempo-traveller.png', '21 Seater Force Traveller White Exterior Profile', 6, 0, NOW());

-- 4. Insert or update 23 Seater Force Traveller (22+1)
INSERT INTO `vehicles` (
    `category_id`, `name`, `slug`, `short_description`, `description`,
    `seats`, `luggage_capacity`, `has_ac`, `features`, `ideal_for`,
    `starting_price`, `price_note`, `primary_image`, `is_featured`, `sort_order`, `is_active`,
    `meta_title`, `meta_description`, `og_image`, `created_at`, `updated_at`
) VALUES (
    @tt_cat_id,
    '23 Seater Force Traveller',
    '23-seater-force-traveller',
    '22+1 Configuration (22 Passengers + 1 Driver). Spacious group coach for 20-22 guests heading to weddings, sangat yatras and outstation tours.',
    '<p>The <strong>23 Seater Force Traveller (22+1 configuration — 22 Passengers + 1 Driver)</strong> gives families, wedding baraats and religious groups the convenience of staying together across long routes.</p><ul><li><strong>Ideal Group Size:</strong> Best suited for 20–22 passengers with comfortable legroom and luggage flexibility.</li><li><strong>Coach Features:</strong> High-capacity AC cooling, cushioned pushback seating, mic &amp; music system, wide centre aisle and carrier storage.</li></ul>',
    22,
    '22 Suitcases + Overhead Bays & Carrier',
    1,
    '["22+1 Passenger Config","High-Capacity AC","Pushback Reclining Seats","Overhead Luggage Racks","Music & Mic System","Long-Route Suspension"]',
    '["20-22 Guests Group Tours","Weddings & Baraat Transfer","Pilgrimage & Sangat Yatras","Avoid Multiple Vehicles"]',
    NULL,
    'On Request — Best Price Guaranteed',
    '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',
    1, 5, 1,
    '23 Seater Force Traveller (22+1) on Rent in Indore | OM Trip and Travels',
    'Hire 23 Seater Force Traveller (22 Passengers + 1 Driver) in Indore for weddings, sangat tours, pilgrimages and large group road trips.',
    '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg',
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

SET @v23_id := (SELECT `id` FROM `vehicles` WHERE `slug` = '23-seater-force-traveller' LIMIT 1);
DELETE FROM `vehicle_images` WHERE `vehicle_id` = @v23_id;
INSERT INTO `vehicle_images` (`vehicle_id`, `image_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`) VALUES
(@v23_id, '/assets/images/fleet/25-seater/vaishno-devi-journey-with-om-traveller.jpg', '23 Seater Force Traveller (22+1) Pilgrimage Group Coach', 1, 1, NOW()),
(@v23_id, '/assets/images/fleet/25-seater/kerala-backwaters-traveller-adventure.jpg', '23 Seater Force Traveller (22+1) Outstation Family Tour', 2, 0, NOW()),
(@v23_id, '/assets/images/fleet/16-seater/dhuandhar-waterfall-travel-adventure.jpg', '23 Seater Force Traveller (22+1) Heritage Excursion', 3, 0, NOW()),
(@v23_id, '/assets/images/fleet/25-seater/om-trip-and-travels-tempo-traveller-interior.jpg', '23 Seater Force Traveller (22+1) Wide Aisle AC Cabin', 4, 0, NOW()),
(@v23_id, '/assets/images/fleet/16-seater/clean-minibus-interior-without-steering-wheel.jpg', '23 Seater Force Traveller (22+1) Overhead Racks & Pushback Seats', 5, 0, NOW()),
(@v23_id, '/assets/images/vehicles/tempo-traveller-interior.png', '23 Seater Force Traveller Passenger Cabin View', 6, 0, NOW());

-- 5. Sync FAQs: update #1 with Alt No using '/' and add Guide Q&As
UPDATE `faqs`
SET `answer` = 'Call +91 99269 00522 / +91 98262 58844 or message us on WhatsApp with your trip dates, route, passenger count and luggage details. No online card payment is needed to hold your booking.'
WHERE `id` = 1;

UPDATE `faqs`
SET `answer` = 'Yes. Every Force Urbania Maharaja, Force Traveller (14+1, 16+1, 20+1, 22+1, 25+1), Toyota Innova Crysta and Toyota Fortuner in our fleet comes with working front and rear AC.'
WHERE `id` = 2;

INSERT INTO `faqs` (`question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`)
SELECT tmp.`question`, tmp.`answer`, 'Fleet', tmp.`sort_order`, 1, NOW()
FROM (
    SELECT 'Why do 15, 17, 21, 23 and 26 Seater Force Travellers mention 14+1, 16+1, 20+1, 22+1 and 25+1?' AS `question`,
           'Commercial Traveller names include the driver seat, while the passenger configuration shows actual guest seats + 1 driver: 15 Seater (14+1), 17 Seater (16+1), 21 Seater (20+1), 23 Seater (22+1) and 26 Seater (25+1). Innova Crysta offers up to 7+1 depending on variant, and Toyota Fortuner seats up to 6+1.' AS `answer`,
           5 AS `sort_order`
    UNION ALL
    SELECT 'Should we choose a vehicle based only on passenger headcount?',
           'No — always factor luggage alongside passengers. For example, 7 guests with small backpacks fit comfortably in a Toyota Innova Crysta, whereas 7 guests carrying large suitcases travel better in a Force Urbania Maharaja. Similarly, 10 guests with small bags fit a 15 Seater (14+1), while heavy suitcases suit a larger Traveller or Urbania.',
           6
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `faqs` f WHERE f.`question` = tmp.`question`);

COMMIT;
