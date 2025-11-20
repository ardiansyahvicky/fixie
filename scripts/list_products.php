<?php
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    echo "Cannot find vendor/autoload.php. Run composer install first." . PHP_EOL;
    exit(1);
}
require $autoload;

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
foreach ($products as $p) {
    echo $p->id . ': ' . $p->title . ' => ' . ($p->image ?? '[null]') . PHP_EOL;
}

echo "\nPublic images folder contains:\n";
foreach (glob(__DIR__ . '/public/images/*') as $f) {
    echo basename($f) . PHP_EOL;
}
