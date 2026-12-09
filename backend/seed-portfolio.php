<?php
// seed-portfolio.php — Upload to public_html/api/public/, run once, then DELETE
// Seeds the 5 existing portfolio projects into the database

// Read credentials from Laravel's .env automatically
$envFile = __DIR__ . '/../.env';
if (!file_exists($envFile)) die(".env not found at $envFile");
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

// Check if already seeded
$count = $pdo->query("SELECT COUNT(*) FROM portfolio_projects")->fetchColumn();
if ($count > 0) {
    echo "Already has $count projects. Delete existing rows first if you want to reseed.\n";
    exit;
}

$projects = [
    [
        'title'            => 'Strand Biolife',
        'category'         => 'Branding',
        'slug'             => 'strandbio',
        'subtitle'         => 'A complete brand identity system for a healthcare diagnostics company — from strategy and visual identity to clinical literature, uniforms and packaging.',
        'overview'         => 'Strand Biolife operates in molecular diagnostics, oncology and cytogenetics — a space where the brand must communicate scientific precision and patient-first care in equal measure. The brief required a complete brand identity system: a distinctive mark, a consistent visual language, and collateral that holds up across clinical environments, outdoor advertising and digital touchpoints.',
        'services_provided'=> 'Brand Strategy · Visual Identity · Stationery · Outdoor · Clinical Literature · Uniforms · Packaging · Website',
        'client_name'      => 'Strand Biolife',
        'year'             => '2023',
        'image'            => null,
        'hero_image'       => null,
        'tone'             => 'ink',
        'shape'            => 'square',
        'column_index'     => 0,
        'sort_order'       => 1,
        'link'             => '/creative/work/strandbio',
        'feature_in_hero'  => 1,
        'is_active'        => 1,
    ],
    [
        'title'            => 'Ettara',
        'category'         => 'Branding · Packaging',
        'slug'             => 'ettara',
        'subtitle'         => 'Brand identity and packaging design for a premium artisanal food brand entering the GCC market.',
        'overview'         => 'Ettara required a brand identity that could position a premium artisanal food product confidently in the GCC retail space. The brief covered naming refinement, visual identity, and packaging design across multiple SKUs.',
        'services_provided'=> 'Brand Identity · Packaging Design · Label Design',
        'client_name'      => 'Ettara',
        'year'             => '2023',
        'image'            => null,
        'hero_image'       => null,
        'tone'             => 'gold',
        'shape'            => 'tall',
        'column_index'     => 0,
        'sort_order'       => 2,
        'link'             => '/creative/work/ettara',
        'feature_in_hero'  => 1,
        'is_active'        => 1,
    ],
    [
        'title'            => 'Helthee Care Clinic',
        'category'         => 'Branding',
        'slug'             => 'helthee',
        'subtitle'         => 'Brand identity for a modern primary care clinic — designed to build patient trust while standing out in a competitive healthcare market.',
        'overview'         => 'Helthee Care Clinic needed a fresh, modern identity that communicated approachability and clinical credibility in equal measure. The brand needed to work across signage, digital, and patient-facing collateral.',
        'services_provided'=> 'Brand Strategy · Visual Identity · Signage · Digital Assets',
        'client_name'      => 'Helthee Care Clinic',
        'year'             => '2023',
        'image'            => null,
        'hero_image'       => null,
        'tone'             => 'teal',
        'shape'            => 'square',
        'column_index'     => 1,
        'sort_order'       => 1,
        'link'             => '/creative/work/helthee',
        'feature_in_hero'  => 1,
        'is_active'        => 1,
    ],
    [
        'title'            => 'The Holiday Basket',
        'category'         => 'Digital Marketing',
        'slug'             => 'holiday-basket',
        'subtitle'         => 'Social media strategy and content production for a gifting brand during the peak UAE gifting season.',
        'overview'         => 'The Holiday Basket engaged us for a focused digital marketing push during the UAE gifting peak. The campaign covered social strategy, content production and paid amplification across Instagram and Facebook.',
        'services_provided'=> 'Social Media Strategy · Content Production · Paid Social',
        'client_name'      => 'The Holiday Basket',
        'year'             => '2024',
        'image'            => null,
        'hero_image'       => null,
        'tone'             => 'sand',
        'shape'            => 'square',
        'column_index'     => 2,
        'sort_order'       => 1,
        'link'             => '/creative/work/holiday-basket',
        'feature_in_hero'  => 0,
        'is_active'        => 1,
    ],
    [
        'title'            => 'ZainCart',
        'category'         => 'Web Development',
        'slug'             => 'zaincart',
        'subtitle'         => 'E-commerce platform development for a UAE-based multi-vendor marketplace.',
        'overview'         => 'ZainCart required a full-featured multi-vendor e-commerce platform built for the UAE market. The brief covered platform architecture, vendor onboarding flows, product catalogue management and a customer-facing storefront.',
        'services_provided'=> 'Web Development · UX/UI Design · Platform Architecture',
        'client_name'      => 'ZainCart',
        'year'             => '2024',
        'image'            => null,
        'hero_image'       => null,
        'tone'             => 'ink',
        'shape'            => 'wide',
        'column_index'     => 3,
        'sort_order'       => 1,
        'link'             => '/creative/work/zaincart',
        'feature_in_hero'  => 1,
        'is_active'        => 1,
    ],
];

$sql = "INSERT INTO portfolio_projects
        (title, category, slug, subtitle, overview, services_provided, client_name, year,
         image, hero_image, tone, shape, column_index, sort_order, link, feature_in_hero, is_active,
         created_at, updated_at)
        VALUES
        (:title, :category, :slug, :subtitle, :overview, :services_provided, :client_name, :year,
         :image, :hero_image, :tone, :shape, :column_index, :sort_order, :link, :feature_in_hero, :is_active,
         NOW(), NOW())";

$stmt = $pdo->prepare($sql);
$inserted = 0;

foreach ($projects as $p) {
    $stmt->execute($p);
    $inserted++;
    echo "OK: Inserted '{$p['title']}'\n";
}

echo "\nDone. $inserted portfolio projects seeded.\n";
echo "DELETE THIS FILE NOW.\n";
