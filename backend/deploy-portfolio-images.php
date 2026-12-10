<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Starting deploy-portfolio-images.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Bootstrapped Laravel OK\n\n";
flush();

// Map slug -> frontend image URL
// Images live in the Next.js public folder at mangrovesglobal.com/images/portfolio/...
$FRONTEND = 'https://www.mangrovesglobal.com';

$images = [
    'strandbio'      => $FRONTEND . '/images/portfolio/strandbio/01.jpg',
    'ettara'         => $FRONTEND . '/images/portfolio/ETTARA/ettara.jpg',
    'helthee'        => $FRONTEND . '/images/portfolio/healthee/branding in biomedical in Dubai helthee.jpg',
    'holiday-basket' => $FRONTEND . '/images/portfolio/holidaybasket/logo-hb.jpg',
    'zaincart'       => $FRONTEND . '/images/portfolio/Zaincart/work-zain-1.jpg',
];

$updated = 0;
$skipped = 0;

foreach ($images as $slug => $imageUrl) {
    $project = DB::table('portfolio_projects')->where('slug', $slug)->first();

    if (!$project) {
        echo "SKIP  slug=$slug — not found in DB\n";
        $skipped++;
        continue;
    }

    DB::table('portfolio_projects')
        ->where('slug', $slug)
        ->update([
            'image'      => $imageUrl,
            'updated_at' => now(),
        ]);

    echo "OK    slug=$slug → $imageUrl\n";
    $updated++;
    flush();
}

echo "\n---\n";
echo "Updated: $updated  Skipped: $skipped\n";
echo "Done at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
