<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$id = $argv[1] ?? 1;
$p = Product::find($id);
if (!$p) {
    echo "Product $id not found\n";
    exit(1);
}

echo "Product ID: {$p->id}\n";
echo "title: {$p->title}\n";
echo "image field: {$p->image}\n";
$asset = asset(ltrim($p->image ?? '', '/'));
echo "asset URL: $asset\n";

$publicPath = __DIR__ . '/../public/' . ltrim($p->image ?? '', '/');
echo "public path: $publicPath\n";
echo "file exists: " . (file_exists($publicPath) ? 'yes' : 'no') . "\n";

// If curl available, try to fetch the URL (localhost must be running)
echo "Attempting HTTP request to asset URL (may fail if server not running)…\n";
if (function_exists('curl_version')) {
    $ch = curl_init($asset);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    echo "HTTP status: $code\n";
    echo "Downloaded bytes: " . strlen($data) . "\n";
} else {
    echo "curl not available in this PHP build.\n";
}
