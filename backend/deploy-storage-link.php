<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Starting deploy-storage-link.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

echo "Bootstrapped Laravel OK\n";
flush();

// Check current state
$publicStorage = $base . '/public/storage';
$target        = $base . '/storage/app/public';

if (is_link($publicStorage)) {
    echo "storage:link already exists → " . readlink($publicStorage) . "\n";
    echo "Target exists: " . (is_dir($target) ? "YES" : "NO") . "\n";
} else {
    echo "No symlink found — running storage:link...\n";
    flush();
    Artisan::call('storage:link');
    echo Artisan::output();
}

// Verify
if (is_link($publicStorage) && is_dir($target)) {
    echo "\nVerification: symlink OK\n";
    echo "Public URL base: " . config('app.url') . "/storage/\n";
} else {
    echo "\nERROR: symlink still not in place. Check server permissions.\n";
}

flush();
echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
