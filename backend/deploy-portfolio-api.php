<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<pre style="font-family:monospace;font-size:14px;">';
echo "Starting deploy-portfolio-api.php\n\n";
flush();

$base = dirname(__DIR__);
$target = $base . '/app/Http/Controllers/Api/PortfolioProjectApiController.php';

$encoded = 'PD9waHAKCm5hbWVzcGFjZSBBcHBcSHR0cFxDb250cm9sbGVyc1xBcGk7Cgp1c2UgQXBwXEh0dHBcQ29udHJvbGxlcnNcQ29udHJvbGxlcjsKdXNlIEFwcFxNb2RlbHNcUG9ydGZvbGlvUHJvamVjdDsKCmNsYXNzIFBvcnRmb2xpb1Byb2plY3RBcGlDb250cm9sbGVyIGV4dGVuZHMgQ29udHJvbGxlcgp7CiAgICAvKioKICAgICAqIExpc3QgYWN0aXZlIHBvcnRmb2xpbyBwcm9qZWN0cyBmb3IgdGhlIENyZWF0aXZlIHdvcmsgZ3JpZC4KICAgICAqIEdFVCAvYXBpL3BvcnRmb2xpby1wcm9qZWN0cwogICAgICovCiAgICBwdWJsaWMgZnVuY3Rpb24gaW5kZXgoKQogICAgewogICAgICAgICRwcm9qZWN0cyA9IFBvcnRmb2xpb1Byb2plY3Q6OndoZXJlKCdpc19hY3RpdmUnLCB0cnVlKQogICAgICAgICAgICAtPm9yZGVyQnkoJ2NvbHVtbl9pbmRleCcpCiAgICAgICAgICAgIC0+b3JkZXJCeSgnc29ydF9vcmRlcicpCiAgICAgICAgICAgIC0+Z2V0KFsKICAgICAgICAgICAgICAgICdpZCcsICd0aXRsZScsICdjYXRlZ29yeScsICdzbHVnJywgJ2ltYWdlJywgJ3RvbmUnLCAnc2hhcGUnLAogICAgICAgICAgICAgICAgJ2NvbHVtbl9pbmRleCcsICdzb3J0X29yZGVyJywgJ2xpbmsnLCAnZmVhdHVyZV9pbl9oZXJvJywKICAgICAgICAgICAgXSk7CgogICAgICAgIHJldHVybiByZXNwb25zZSgpLT5qc29uKFsnZGF0YScgPT4gJHByb2plY3RzXSk7CiAgICB9CgogICAgLyoqCiAgICAgKiBSZXR1cm4gY2FzZSBzdHVkeSBjb250ZW50IGZvciBhIHNpbmdsZSBwcm9qZWN0IGJ5IHNsdWcuCiAgICAgKiBHRVQgL2FwaS9wb3J0Zm9saW8tcHJvamVjdHMve3NsdWd9CiAgICAgKi8KICAgIHB1YmxpYyBmdW5jdGlvbiBzaG93KHN0cmluZyAkc2x1ZykKICAgIHsKICAgICAgICAkcHJvamVjdCA9IFBvcnRmb2xpb1Byb2plY3Q6OndoZXJlKCdzbHVnJywgJHNsdWcpCiAgICAgICAgICAgIC0+d2hlcmUoJ2lzX2FjdGl2ZScsIHRydWUpCiAgICAgICAgICAgIC0+Zmlyc3QoWwogICAgICAgICAgICAgICAgJ2lkJywgJ3RpdGxlJywgJ2NhdGVnb3J5JywgJ3NsdWcnLCAnc3VidGl0bGUnLCAnb3ZlcnZpZXcnLAogICAgICAgICAgICAgICAgJ3NlcnZpY2VzX3Byb3ZpZGVkJywgJ2NsaWVudF9uYW1lJywgJ3llYXInLAogICAgICAgICAgICAgICAgJ2hlcm9faW1hZ2UnLCAnZ2FsbGVyeV9pbWFnZXMnLAogICAgICAgICAgICAgICAgJ21ldGFfdGl0bGUnLCAnbWV0YV9kZXNjcmlwdGlvbicsICdmb2N1c19rZXl3b3JkJywgJ29nX2ltYWdlJywKICAgICAgICAgICAgXSk7CgogICAgICAgIGlmICghJHByb2plY3QpIHsKICAgICAgICAgICAgcmV0dXJuIHJlc3BvbnNlKCktPmpzb24oWydkYXRhJyA9PiBudWxsXSwgNDA0KTsKICAgICAgICB9CgogICAgICAgIHJldHVybiByZXNwb25zZSgpLT5qc29uKFsnZGF0YScgPT4gJHByb2plY3RdKTsKICAgIH0KfQo=';

$content = base64_decode($encoded);
if (!$content) {
    echo "ERROR: base64 decode failed\n</pre>";
    exit(1);
}

if (file_put_contents($target, $content) === false) {
    echo "ERROR: could not write $target\n</pre>";
    exit(1);
}

echo "OK  PortfolioProjectApiController.php\n";
echo "    (slug field now included in /api/portfolio-projects response)\n\n";

require $base . '/vendor/autoload.php';
$app = require_once $base . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;
Artisan::call('cache:clear');
echo "OK  cache cleared\n";

echo "\nDone at " . date('Y-m-d H:i:s') . " UTC\n";
echo '</pre>';

@unlink(__FILE__);
