<?php
// migrate-portfolio-fields.php
// Upload to public_html/api/public/, visit the URL once, then DELETE immediately.
// Runs the portfolio case study migration and seeds the 5 projects.

$envFile = __DIR__ . '/../.env';
if (!file_exists($envFile)) die(".env not found");
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
    [$k, $v] = explode('=', $line, 2);
    $_ENV[trim($k)] = trim($v);
}
$host = $_ENV['DB_HOST']     ?? '127.0.0.1';
$db   = $_ENV['DB_DATABASE'] ?? '';
$user = $_ENV['DB_USERNAME'] ?? '';
$pass = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (Exception $e) {
    die("DB connection failed: " . $e->getMessage());
}

echo "<pre>\n";

// ── STEP 1: Run migration ──────────────────────────────────────────────────
$columns = $pdo->query("SHOW COLUMNS FROM portfolio_projects")->fetchAll(PDO::FETCH_COLUMN);

$toAdd = [
    'slug'              => "ADD COLUMN `slug` varchar(100) DEFAULT NULL UNIQUE AFTER `title`",
    'subtitle'          => "ADD COLUMN `subtitle` varchar(500) DEFAULT NULL AFTER `slug`",
    'overview'          => "ADD COLUMN `overview` text DEFAULT NULL AFTER `subtitle`",
    'services_provided' => "ADD COLUMN `services_provided` varchar(500) DEFAULT NULL AFTER `overview`",
    'client_name'       => "ADD COLUMN `client_name` varchar(255) DEFAULT NULL AFTER `services_provided`",
    'year'              => "ADD COLUMN `year` varchar(10) DEFAULT NULL AFTER `client_name`",
    'hero_image'        => "ADD COLUMN `hero_image` varchar(255) DEFAULT NULL AFTER `image`",
    'gallery_images'    => "ADD COLUMN `gallery_images` json DEFAULT NULL AFTER `hero_image`",
    'meta_title'        => "ADD COLUMN `meta_title` varchar(255) DEFAULT NULL",
    'meta_description'  => "ADD COLUMN `meta_description` text DEFAULT NULL",
    'focus_keyword'     => "ADD COLUMN `focus_keyword` varchar(255) DEFAULT NULL",
    'og_image'          => "ADD COLUMN `og_image` varchar(255) DEFAULT NULL",
];

foreach ($toAdd as $col => $ddl) {
    if (in_array($col, $columns)) {
        echo "SKIP: column `$col` already exists\n";
        continue;
    }
    $pdo->exec("ALTER TABLE portfolio_projects $ddl");
    echo "OK: added column `$col`\n";
}

echo "\n── Migration done ──\n\n";

// ── STEP 2: Seed projects (only if table is empty) ─────────────────────────
$count = $pdo->query("SELECT COUNT(*) FROM portfolio_projects")->fetchColumn();
if ($count > 0) {
    echo "SKIP seed: table already has $count rows.\n";
    echo "To update slugs on existing rows, run the UPDATE statements below manually.\n\n";

    // Print UPDATE statements for existing rows that need slugs
    $rows = $pdo->query("SELECT id, title, slug FROM portfolio_projects")->fetchAll(PDO::FETCH_ASSOC);
    $map = [
        'Strand Biolife'       => 'strandbio',
        'Ettara'               => 'ettara',
        'Helthee Care Clinic'  => 'helthee',
        'The Holiday Basket'   => 'holiday-basket',
        'ZainCart'             => 'zaincart',
    ];
    foreach ($rows as $row) {
        $slug = $map[$row['title']] ?? null;
        if ($slug && !$row['slug']) {
            $pdo->exec("UPDATE portfolio_projects SET slug='$slug' WHERE id={$row['id']}");
            echo "UPDATED: set slug='$slug' on id={$row['id']} ({$row['title']})\n";
        } elseif ($row['slug']) {
            echo "OK: id={$row['id']} ({$row['title']}) already has slug='{$row['slug']}'\n";
        }
    }

    echo "\nDone.\nDELETE THIS FILE NOW.\n";
    exit;
}

$projects = [
    ['Strand Biolife','Branding','strandbio','A complete brand identity system for a healthcare diagnostics company — from strategy and visual identity to clinical literature, uniforms and packaging.','Strand Biolife operates in molecular diagnostics, oncology and cytogenetics — a space where the brand must communicate scientific precision and patient-first care in equal measure.','Brand Strategy · Visual Identity · Stationery · Outdoor · Clinical Literature · Uniforms · Packaging · Website','Strand Biolife','2023','ink','square',0,1,'/creative/work/strandbio',1,1],
    ['Ettara','Branding · Packaging','ettara','Brand identity and packaging design for a premium artisanal food brand entering the GCC market.','Ettara required a brand identity that could position a premium artisanal food product confidently in the GCC retail space.','Brand Identity · Packaging Design · Label Design','Ettara','2023','gold','tall',0,2,'/creative/work/ettara',1,1],
    ['Helthee Care Clinic','Branding','helthee','Brand identity for a modern primary care clinic — designed to build patient trust while standing out in a competitive healthcare market.','Helthee Care Clinic needed a fresh, modern identity that communicated approachability and clinical credibility in equal measure.','Brand Strategy · Visual Identity · Signage · Digital Assets','Helthee Care Clinic','2023','teal','square',1,1,'/creative/work/helthee',1,1],
    ['The Holiday Basket','Digital Marketing','holiday-basket','Social media strategy and content production for a gifting brand during the peak UAE gifting season.','The Holiday Basket engaged us for a focused digital marketing push during the UAE gifting peak.','Social Media Strategy · Content Production · Paid Social','The Holiday Basket','2024','sand','square',2,1,'/creative/work/holiday-basket',0,1],
    ['ZainCart','Web Development','zaincart','E-commerce platform development for a UAE-based multi-vendor marketplace.','ZainCart required a full-featured multi-vendor e-commerce platform built for the UAE market.','Web Development · UX/UI Design · Platform Architecture','ZainCart','2024','ink','wide',3,1,'/creative/work/zaincart',1,1],
];

$stmt = $pdo->prepare("INSERT INTO portfolio_projects
    (title, category, slug, subtitle, overview, services_provided, client_name, year,
     tone, shape, column_index, sort_order, link, feature_in_hero, is_active, created_at, updated_at)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");

foreach ($projects as $p) {
    $stmt->execute($p);
    echo "OK: inserted '{$p[0]}'\n";
}

echo "\nDone. " . count($projects) . " projects seeded.\nDELETE THIS FILE NOW.\n</pre>";
