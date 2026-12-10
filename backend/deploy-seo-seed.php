<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Starting deploy-seo-seed.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

echo "Bootstrapped Laravel OK\n\n";
flush();

// Run the PageSeoSeeder (uses updateOrCreate — safe to re-run)
$exit = Artisan::call('db:seed', ['--class' => 'PageSeoSeeder', '--force' => true]);
$output = Artisan::output();

if ($exit === 0) {
    echo "OK  PageSeoSeeder ran successfully\n";
    echo $output . "\n";
} else {
    echo "ERROR  Seeder exited with code $exit\n";
    echo $output . "\n";
    echo '</pre>';
    @unlink(__FILE__);
    exit(1);
}

// Verify a sample of records
use Illuminate\Support\Facades\DB;

$sample = DB::table('page_seo')
    ->whereIn('page_key', [
        'creative-advertising', 'creative-branding', 'creative-digital-marketing',
        'creative-content-production', 'creative-web-development',
        'logistics-sea-freight', 'logistics-air-freight', 'logistics-road-transport',
        'logistics-customs-clearance', 'logistics-warehousing', 'logistics-freight-coordination',
    ])
    ->get(['page_key', 'og_image', 'schema_type', 'focus_keyword', 'meta_description']);

echo "\nSEO records (Creative + Logistics service pages):\n";
echo str_repeat('-', 80) . "\n";

foreach ($sample as $row) {
    $descLen = strlen($row->meta_description ?? '');
    echo "page_key     : {$row->page_key}\n";
    echo "og_image     : " . ($row->og_image ? substr($row->og_image, 30) : 'MISSING') . "\n";
    echo "schema_type  : " . ($row->schema_type ?? 'NONE') . "\n";
    echo "focus_keyword: " . ($row->focus_keyword ? 'SET' : 'MISSING') . "\n";
    echo "desc_length  : {$descLen} chars" . ($descLen > 160 ? ' [LONG]' : ' [OK]') . "\n";
    echo "\n";
    flush();
}

$total = DB::table('page_seo')->count();
$withOg = DB::table('page_seo')->whereNotNull('og_image')->where('og_image', '!=', '')->count();
$withSchema = DB::table('page_seo')->whereNotNull('schema_type')->where('schema_type', '!=', '')->count();

echo str_repeat('-', 80) . "\n";
echo "Total SEO records : $total\n";
echo "With OG image     : $withOg\n";
echo "With schema_type  : $withSchema\n";
echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
