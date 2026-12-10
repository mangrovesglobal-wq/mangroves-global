<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "deploy-cache-clear.php\n\n";

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

Artisan::call('cache:clear');
echo "OK  cache:clear\n";

Artisan::call('config:clear');
echo "OK  config:clear\n";

Artisan::call('view:clear');
echo "OK  view:clear\n";

Artisan::call('route:clear');
echo "OK  route:clear\n";

echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
