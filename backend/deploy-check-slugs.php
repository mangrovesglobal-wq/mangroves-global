<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Portfolio projects in DB:\n\n";

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$projects = DB::table('portfolio_projects')->get(['id', 'title', 'slug', 'column_index', 'sort_order', 'image', 'is_active']);

foreach ($projects as $p) {
    echo "id={$p->id}  slug=[{$p->slug}]  title=[{$p->title}]  active={$p->is_active}\n";
    echo "       image=[{$p->image}]\n\n";
}

echo "Total: " . count($projects) . "\n";
echo '</pre>';

@unlink(__FILE__);
