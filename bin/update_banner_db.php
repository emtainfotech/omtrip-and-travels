<?php
require_once __DIR__ . '/../vendor/autoload.php';
\Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$banners = [
    [
        'id' => 1,
        'title' => 'Indore to Ujjain Mahakal Darshan',
        'subtitle' => 'Experience Divine Bhasma Aarti at Shri Mahakaleshwar Jyotirlinga & Holy Ram Ghat on Kshipra River. 24x7 Guaranteed Pickups.',
        'image_path' => '/assets/images/banners/banner-ujjain.jpg',
        'cta_text' => 'Book Ujjain Darshan',
        'cta_url' => '/packages/indore-to-ujjain-mahakal-darshan',
        'cta_type' => 'link',
        'sort_order' => 1,
        'is_active' => 1
    ],
    [
        'id' => 2,
        'title' => 'Ujjain & Omkareshwar Jyotirlinga Yatra',
        'subtitle' => 'Holy Narmada River Ghats & Sacred Twin Jyotirlinga Darshan. Clean & Sanitized AC Vehicles for Family Groups.',
        'image_path' => '/assets/images/banners/banner-omkareshwar.jpg',
        'cta_text' => 'View Omkareshwar Tour',
        'cta_url' => '/packages/indore-to-omkareshwar-jyotirlinga',
        'cta_type' => 'link',
        'sort_order' => 2,
        'is_active' => 1
    ],
    [
        'id' => 3,
        'title' => 'Indore to Bhopal & Sanchi Stupa Tour',
        'subtitle' => 'Historic UNESCO World Heritage Sanchi Stupa & Scenic Bhojtal Upper Lake. Smooth & Comfortable Highway Travel.',
        'image_path' => '/assets/images/banners/banner-bhopal.jpg',
        'cta_text' => 'Explore Bhopal & Sanchi',
        'cta_url' => '/packages',
        'cta_type' => 'link',
        'sort_order' => 3,
        'is_active' => 1
    ],
    [
        'id' => 4,
        'title' => 'Maheshwar Fort & Mandu Heritage Tour',
        'subtitle' => 'Grand Queen Ahilya Fort on the Sacred Narmada River & Historic Palaces of Central India. Luxury Group Travel.',
        'image_path' => '/assets/images/banners/banner-maharaja-fleet.jpg',
        'cta_text' => 'Explore Heritage Tour',
        'cta_url' => '/packages/maheshwar-mandu-heritage',
        'cta_type' => 'link',
        'sort_order' => 4,
        'is_active' => 1
    ]
];

foreach ($banners as $b) {
    $stmt = $pdo->prepare("UPDATE banners SET title = :title, subtitle = :subtitle, image_path = :image_path, cta_text = :cta_text, cta_url = :cta_url, cta_type = :cta_type, sort_order = :sort_order, is_active = :is_active WHERE id = :id");
    $stmt->execute($b);
}

echo "Hero banners database updated successfully!\n";
