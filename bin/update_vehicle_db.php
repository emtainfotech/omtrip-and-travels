<?php
require_once __DIR__ . '/../vendor/autoload.php';
$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("UPDATE vehicles SET primary_image = '/assets/images/vehicles/urbania-white.jpg' WHERE slug = 'force-urbania'");
$pdo->exec("UPDATE gallery_items SET image_path = '/assets/images/vehicles/urbania-white.jpg' WHERE id = 1");
$pdo->exec("UPDATE blog_posts SET featured_image = '/assets/images/vehicles/urbania-white.jpg' WHERE id = 3");

echo "Updated vehicles, gallery_items, and blog_posts to use /assets/images/vehicles/urbania-white.jpg\n";
