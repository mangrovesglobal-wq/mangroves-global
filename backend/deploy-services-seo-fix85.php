<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "deploy-services-seo-fix85.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$fixes = [
    'last-mile-distribution' => [
        'meta_title'       => 'Last-Mile Distribution UAE | Final Delivery Dubai GCC',
        'meta_description' => 'Last-mile delivery coordination across the UAE — connecting warehouse partners with final delivery operators for retail, B2B and e-commerce fulfilment across Dubai and the GCC.',
        'focus_keyword'    => 'last mile distribution UAE Dubai',
    ],
    'import-export' => [
        'meta_title'       => 'Import & Export Coordination UAE | Dubai GCC Logistics',
        'meta_description' => 'Import and export coordination for UAE businesses — documentation, compliance, shipping and customs support across sea, air and road freight for Dubai and GCC trade routes.',
        'focus_keyword'    => 'import export coordination UAE Dubai',
    ],
];

foreach ($fixes as $slug => $fields) {
    $affected = DB::table('services')
        ->where('slug', $slug)
        ->update(array_merge($fields, ['updated_at' => now()]));

    $row = DB::table('services')->where('slug', $slug)
        ->first(['meta_title', 'meta_description', 'focus_keyword', 'og_image', 'og_title', 'schema_type']);

    $score = 0;
    $tl = strlen($row->meta_title ?? '');
    $dl = strlen($row->meta_description ?? '');
    if ($tl >= 30 && $tl <= 60) $score += 25; elseif ($tl > 0) $score += 10;
    if ($dl >= 100 && $dl <= 160) $score += 25; elseif ($dl > 0) $score += 10;
    if ($row->focus_keyword) $score += 15;
    if ($row->og_image)      $score += 15;
    if ($row->og_title)      $score += 10;
    if ($row->schema_type)   $score += 10;

    echo "OK    $slug — score=" . min($score, 100) . " (desc={$dl} chars)\n";
    flush();
}

echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
