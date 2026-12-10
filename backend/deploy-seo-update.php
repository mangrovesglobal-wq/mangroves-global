<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "deploy-seo-update.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$BASE = 'https://mangrovesglobal.com';

// Fields we know exist in page_seo: og_image, schema_type, focus_keyword, og_title, og_description
// Raw updates — bypass ORM to avoid column-not-found errors
$updates = [

    // ── Creative service pages ────────────────────────────────────────────
    'creative-advertising' => [
        'og_image'      => $BASE . '/images/Advertising.jpg',
        'og_title'      => 'Advertising Agency UAE | Campaign Strategy Dubai GCC',
        'og_description'=> 'Advertising campaigns and communication strategy for UAE businesses — objective-first planning, creative development and execution across UAE media.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'advertising agency UAE Dubai',
    ],
    'creative-branding' => [
        'og_image'      => $BASE . '/images/Branding.jpg',
        'og_title'      => 'Branding Agency UAE | Brand Identity & Strategy Dubai GCC',
        'og_description'=> 'Brand strategy, visual identity, naming and brand guidelines for UAE businesses — bilingual English and Arabic branding built for the GCC market.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'branding agency UAE Dubai',
    ],
    'creative-digital-marketing' => [
        'og_image'      => $BASE . '/images/Digital%20marketing.jpg',
        'og_title'      => 'Digital Marketing Agency UAE | SEO, Social & Paid Ads Dubai',
        'og_description'=> 'Digital marketing strategy, SEO, social media marketing, Google and Meta paid ads, and performance analytics for UAE and GCC businesses.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'digital marketing agency UAE Dubai',
    ],
    'creative-content-production' => [
        'og_image'      => $BASE . '/images/CONTENT%20PRODUCTIONS.jpg',
        'og_title'      => 'Content Production Agency UAE | Video, Photo & Copy Dubai',
        'og_description'=> 'Corporate video production, photography, copywriting and motion graphics for UAE businesses. In-house studio, Arabic and English content.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'content production agency UAE Dubai',
    ],
    'creative-web-development' => [
        'og_image'      => $BASE . '/images/Design.jpg',
        'og_title'      => 'Web Development Agency UAE | Website Design Dubai GCC',
        'og_description'=> 'Corporate websites, landing pages, e-commerce and CMS development for UAE businesses — mobile-first, SEO-structured and CMS-powered.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'web development agency UAE Dubai',
    ],

    // ── Logistics service pages ───────────────────────────────────────────
    'logistics-sea-freight' => [
        'og_image'      => $BASE . '/images/aerial-view-container-cargo-ship-sea.jpg',
        'og_title'      => 'Sea Freight Coordination UAE — FCL & LCL Shipping | Mangroves Global',
        'og_description'=> 'FCL and LCL sea freight coordination from India and international origins to UAE and GCC ports — Jebel Ali, Port Rashid, Abu Dhabi and Khalifa.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'sea freight coordination UAE Dubai',
    ],
    'logistics-air-freight' => [
        'og_image'      => $BASE . '/images/air-freight-cargo-plane-port.jpg',
        'og_title'      => 'Air Freight Coordination UAE | Time-Sensitive Cargo Dubai',
        'og_description'=> 'Air cargo coordination from India and international origins to Dubai and Abu Dhabi airports — temperature-sensitive goods and express cargo.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'air freight coordination UAE Dubai',
    ],
    'logistics-road-transport' => [
        'og_image'      => $BASE . '/images/commercial-trucks-lined-up-logistics-hub-sunset.jpg',
        'og_title'      => 'UAE Road Transport Coordination — GCC Trucking | Mangroves Global',
        'og_description'=> 'Cross-border and domestic road freight coordination across UAE, Saudi Arabia, Oman and Qatar through a vetted transport operator network.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'road transport coordination UAE GCC trucking',
        'meta_description' => 'Road freight and cargo trucking coordination across UAE and GCC — connecting Dubai, Abu Dhabi, Saudi Arabia, Oman and Qatar via qualified transport operators.',
    ],
    'logistics-customs-clearance' => [
        'og_image'      => $BASE . '/images/customs-clearance-cargo-ship-uae.jpg',
        'og_title'      => 'UAE Customs Clearance Coordination | Mangroves Global Logistics',
        'og_description'=> 'Customs documentation and clearance coordination for UAE and GCC imports and exports — working alongside licensed customs brokers at Jebel Ali and Dubai.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'customs clearance coordination UAE Dubai',
    ],
    'logistics-warehousing' => [
        'og_image'      => $BASE . '/images/logistics-global-network-hero.jpg',
        'og_title'      => 'UAE Warehousing & 3PL Coordination | Mangroves Global Logistics',
        'og_description'=> 'Third-party warehousing and 3PL logistics coordination in the UAE — bonded and commercial storage, inventory management and pick-and-pack.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'warehousing 3PL coordination UAE Dubai',
    ],
    'logistics-freight-coordination' => [
        'og_image'      => $BASE . '/images/aerial-view-cargo-port-with-shipping-containers-cranes.jpg',
        'og_title'      => 'Freight Coordination UAE | One Contact for Sea, Air & Road',
        'og_description'=> 'Freight coordination across sea, air and road for UAE and GCC shipments — one point of contact managing booking, documentation and partner communication.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'freight coordination UAE Dubai sea air road',
    ],
    'logistics-supply-chain' => [
        'og_image'      => $BASE . '/images/mangroves-global-logistics-smart-port-night.jpg',
        'og_title'      => 'Supply Chain Consulting UAE | Logistics Strategy Dubai GCC',
        'og_description'=> 'Supply chain analysis and logistics strategy for UAE importers and distributors — route optimisation, partner selection and cost benchmarking.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'supply chain consulting UAE Dubai',
    ],
    'logistics-import-export' => [
        'og_image'      => $BASE . '/images/mangroves-global-import-export-dp-world-port.jpg',
        'og_title'      => 'UAE Import & Export Coordination | Mangroves Global Logistics',
        'og_description'=> 'Import and export coordination for UAE businesses — documentation, compliance, shipping and customs support across sea, air and road freight.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'import export coordination UAE Dubai',
    ],
    'logistics-last-mile' => [
        'og_image'      => $BASE . '/images/commercial-trucks-lined-up-logistics-hub-sunset.jpg',
        'og_title'      => 'Last-Mile Distribution UAE | Final Delivery Coordination Dubai',
        'og_description'=> 'Last-mile delivery coordination across the UAE — connecting warehouse partners with final delivery operators for retail, B2B and e-commerce fulfilment.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'last mile distribution UAE Dubai',
    ],

    // ── Creative division pages ───────────────────────────────────────────
    'creative' => [
        'og_image'      => $BASE . '/images/Branding.jpg',
        'og_title'      => 'Creative Division | Branding, Digital & Content Agency UAE',
        'og_description'=> 'Brand strategy, digital marketing, content production and web development for UAE businesses — Mangroves Global Creative division, based in Dubai.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'creative agency branding digital marketing UAE Dubai',
    ],
    'creative-services' => [
        'og_image'      => $BASE . '/images/Advertising.jpg',
        'og_title'      => 'Creative Services UAE | Branding, Digital & Content Dubai',
        'og_description'=> 'Full-service creative offering: branding, advertising, digital marketing, content production and web development for UAE and GCC businesses.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'creative services agency UAE Dubai',
    ],
    'creative-work' => [
        'og_image'      => $BASE . '/images/portfolio/strandbio/01.jpg',
        'og_title'      => 'Selected Work | UAE Creative Portfolio — Mangroves Global',
        'og_description'=> 'Branding, digital marketing, content and web projects for UAE businesses — a curated portfolio from Mangroves Global Creative.',
        'schema_type'   => 'CollectionPage',
        'focus_keyword' => 'UAE branding portfolio creative agency work',
    ],

    // ── Logistics division pages ──────────────────────────────────────────
    'logistics' => [
        'og_image'      => $BASE . '/images/mangroves-global-logistics-smart-port-night.jpg',
        'og_title'      => 'Logistics Division UAE | Freight Coordination Dubai GCC',
        'og_description'=> 'Sea freight, air freight, road transport, customs clearance and warehousing coordination for UAE and GCC importers and exporters.',
        'schema_type'   => 'Service',
        'focus_keyword' => 'logistics freight coordination UAE Dubai GCC',
    ],
];

$updated = 0;
$skipped = 0;
$errors  = 0;

foreach ($updates as $pageKey => $fields) {
    try {
        $exists = DB::table('page_seo')->where('page_key', $pageKey)->exists();
        if (!$exists) {
            echo "SKIP  $pageKey — record not found in page_seo\n";
            $skipped++;
            continue;
        }

        DB::table('page_seo')
            ->where('page_key', $pageKey)
            ->update(array_merge($fields, ['updated_at' => now()]));

        echo "OK    $pageKey\n";
        $updated++;
        flush();
    } catch (Exception $e) {
        echo "ERR   $pageKey — " . $e->getMessage() . "\n";
        $errors++;
        flush();
    }
}

echo "\n---\n";
echo "Updated: $updated  Skipped: $skipped  Errors: $errors\n";

// Quick score check
echo "\nScore check (sample):\n";
$sample = DB::table('page_seo')
    ->whereIn('page_key', array_keys($updates))
    ->get(['page_key', 'og_image', 'schema_type', 'focus_keyword']);

foreach ($sample as $row) {
    $ok = $row->og_image && $row->schema_type && $row->focus_keyword;
    echo ($ok ? 'PASS' : 'FAIL') . "  {$row->page_key}\n";
}

echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
