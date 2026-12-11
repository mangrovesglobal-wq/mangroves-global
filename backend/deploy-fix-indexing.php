<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "deploy-fix-indexing.php\n\n";
flush();

$base = dirname(__DIR__);
chdir($base);

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$SITE = 'https://mangrovesglobal.com';

// ── 1. Fix trading-become-a-partner page SEO record ─────────────────────────
// This page redirects to /become-a-partner — it must not be indexed as its own URL.
$affected = DB::table('page_seo')
    ->where('page_key', 'trading-become-a-partner')
    ->update([
        'canonical_url'   => $SITE . '/become-a-partner',
        'robots'          => 'noindex,follow',
        'sitemap_include' => false,
        'updated_at'      => now(),
    ]);
echo "page_seo  trading-become-a-partner  -> noindex, canonical=/become-a-partner  (rows=" . $affected . ")\n";

// ── 2. Fix all page_seo canonical URLs ──────────────────────────────────────
// Strip any trailing slashes, ensure https, no www.
$rows = DB::table('page_seo')->get(['id', 'page_key', 'canonical_url']);
$fixedCanonicals = 0;
foreach ($rows as $row) {
    if (!$row->canonical_url) continue;
    $fixed = rtrim($row->canonical_url, '/');
    $fixed = str_replace('http://', 'https://', $fixed);
    $fixed = str_replace('https://www.', 'https://', $fixed);
    if ($fixed !== $row->canonical_url) {
        DB::table('page_seo')->where('id', $row->id)->update([
            'canonical_url' => $fixed,
            'updated_at'    => now(),
        ]);
        echo "page_seo  " . $row->page_key . "  canonical fixed: " . $row->canonical_url . " -> " . $fixed . "\n";
        $fixedCanonicals++;
    }
}
echo "page_seo canonical fixes: " . $fixedCanonicals . " rows updated\n\n";

// ── 3. Ensure all blog posts have canonical URLs set ─────────────────────────
// Map division => URL prefix
$divisionPrefixMap = [
    'trading'   => $SITE . '/trading/blog',
    'logistics' => $SITE . '/logistics/blog',
    'creative'  => $SITE . '/creative/blog',
];

$blogPosts = DB::table('blog_posts')
    ->whereIn('division', array_keys($divisionPrefixMap))
    ->get(['id', 'division', 'slug', 'canonical_url', 'robots']);

$fixedBlog = 0;
foreach ($blogPosts as $post) {
    $prefix       = $divisionPrefixMap[$post->division] ?? null;
    if (!$prefix) continue;
    $correctUrl   = $prefix . '/' . $post->slug;
    $needsUpdate  = false;
    $updates      = ['updated_at' => now()];

    // Fix missing or malformed canonical
    $currentCanonical = $post->canonical_url ?? '';
    $currentCanonical = rtrim($currentCanonical, '/');
    $currentCanonical = str_replace('http://', 'https://', $currentCanonical);
    $currentCanonical = str_replace('https://www.', 'https://', $currentCanonical);
    if ($currentCanonical !== $correctUrl) {
        $updates['canonical_url'] = $correctUrl;
        $needsUpdate = true;
    }

    // Ensure robots is index,follow for published posts
    if (!$post->robots || $post->robots !== 'index,follow') {
        $updates['robots'] = 'index,follow';
        $needsUpdate = true;
    }

    if ($needsUpdate) {
        DB::table('blog_posts')->where('id', $post->id)->update($updates);
        $fixedBlog++;
        echo "blog_post " . $post->division . "/" . $post->slug . "  canonical set to " . $correctUrl . "\n";
    }
}
echo "\nblog_post canonical fixes: " . $fixedBlog . " rows updated\n\n";

// ── 4. Summary ───────────────────────────────────────────────────────────────
$totalPageSeos  = DB::table('page_seo')->count();
$totalBlogPosts = DB::table('blog_posts')->where('status', 'published')->count();
$withCanonical  = DB::table('blog_posts')->whereNotNull('canonical_url')->count();

echo "page_seo  total rows : " . $totalPageSeos . "\n";
echo "blog_post published  : " . $totalBlogPosts . "\n";
echo "blog_post w/canonical: " . $withCanonical . "\n";
echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
