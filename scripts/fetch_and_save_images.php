<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$dir = __DIR__ . '/../public/images';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$products = Product::all();
foreach ($products as $p) {
    $url = $p->image;
    if (!$url) {
        echo "Product {$p->id} has no image, skipping\n";
        continue;
    }

    // If the URL looks like a remote URL, try to download
    if (preg_match('#^https?://#', $url)) {
        $target = $dir . '/fixie-' . $p->id . '.jpg';
        echo "Fetching product {$p->id} from {$url} ... ";
        $data = @file_get_contents($url);
        if ($data === false) {
            echo "failed (file_get_contents)\n";
            // try with curl
            $ch = curl_init($url);
            $fp = fopen($target, 'w');
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $ok = curl_exec($ch);
            curl_close($ch);
            fclose($fp);
            if ($ok) {
                echo "saved via curl\n";
                $p->image = '/images/fixie-' . $p->id . '.jpg';
                $p->save();
            } else {
                echo "curl failed\n";
            }
        } else {
            file_put_contents($target, $data);
            echo "saved\n";
            $p->image = '/images/fixie-' . $p->id . '.jpg';
            $p->save();
        }
    } else {
        echo "Product {$p->id} image is local or not a URL ({$url}), skipping download.\n";
    }
}

echo "Done.\n";
