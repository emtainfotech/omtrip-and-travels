<?php
declare(strict_types=1);

/**
 * bin/export_mysql_seed.php
 * Exports all current content from storage/database.sqlite into MySQL-compatible
 * INSERT statements in database/seed.sql, and writes a single combined file
 * database/hostinger_install.sql (schema.sql + seed.sql) for 1-click phpMyAdmin import.
 */

$sqlitePath = __DIR__ . '/../storage/database.sqlite';
$pdo = new PDO('sqlite:' . $sqlitePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Normalize vehicles.ideal_for / features so they are always valid JSON arrays (MySQL JSON column safe)
$vehRows = $pdo->query("SELECT id, features, ideal_for FROM vehicles")->fetchAll();
$updVeh  = $pdo->prepare("UPDATE vehicles SET features = ?, ideal_for = ? WHERE id = ?");
foreach ($vehRows as $vr) {
    $normJson = static function (?string $raw): string {
        $raw = trim((string)$raw);
        if ($raw === '') return '[]';
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return json_encode($decoded, JSON_UNESCAPED_UNICODE);
        }
        $parts = array_values(array_filter(array_map('trim', explode(',', $raw)), static fn($s) => $s !== ''));
        return json_encode($parts, JSON_UNESCAPED_UNICODE);
    };
    $updVeh->execute([$normJson($vr['features']), $normJson($vr['ideal_for']), $vr['id']]);
}

// Ordered to satisfy foreign key constraints cleanly
$tables = [
    'admins',
    'settings',
    'vehicle_categories',
    'vehicles',
    'vehicle_images',
    'tour_packages',
    'package_vehicles',
    'package_images',
    'blog_categories',
    'blog_posts',
    'blog_tags',
    'blog_post_tags',
    'testimonials',
    'gallery_items',
    'faqs',
    'banners',
    'pages_seo',
];

function mysqlLiteral(PDO $sqlitePdo, mixed $val): string
{
    if ($val === null) {
        return 'NULL';
    }
    if (is_int($val) || is_float($val)) {
        return (string)$val;
    }
    $str = (string)$val;
    // Escape backslashes, single quotes, newlines, carriage returns for MySQL
    $escaped = str_replace(
        ['\\', "\0", "\n", "\r", "'", '"', "\x1a"],
        ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'],
        $str
    );
    return "'" . $escaped . "'";
}

$out  = "-- ============================================================================\n";
$out .= "-- OM Trip and Travels — MySQL Seed Data (synced from live SQLite DB)\n";
$out .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$out .= "-- ============================================================================\n\n";
$out .= "SET NAMES utf8mb4;\n";
$out .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

$totalRows = 0;

foreach ($tables as $table) {
    $exists = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote($table))->fetchColumn();
    if (!$exists) {
        continue;
    }
    $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll();
    if (empty($rows)) {
        continue;
    }

    $out .= "-- Table: {$table} (" . count($rows) . " rows)\n";
    $out .= "TRUNCATE TABLE `{$table}`;\n";

    $cols = array_keys($rows[0]);
    $colList = '`' . implode('`, `', $cols) . '`';

    foreach ($rows as $row) {
        $vals = [];
        foreach ($cols as $col) {
            $vals[] = mysqlLiteral($pdo, $row[$col]);
        }
        $out .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
        $totalRows++;
    }
    $out .= "\n";
}

$out .= "SET FOREIGN_KEY_CHECKS = 1;\n";

$seedPath = __DIR__ . '/../database/seed.sql';
file_put_contents($seedPath, $out);

$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
$combinedPath = __DIR__ . '/../database/hostinger_install.sql';
file_put_contents($combinedPath, $schema . "\n\n" . $out);

echo "Exported {$totalRows} rows to database/seed.sql and database/hostinger_install.sql\n";
