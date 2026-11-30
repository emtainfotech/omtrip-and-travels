<?php
require_once __DIR__ . '/../vendor/autoload.php';
$pdo = new PDO('sqlite:' . __DIR__ . '/../storage/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("UPDATE vehicles SET primary_image = '/assets/images/vehicles/urbania-white.jpg' WHERE slug = 'force-urbania'");
echo "Updated Force Urbania primary_image to /assets/images/vehicles/urbania-white.jpg\n";
