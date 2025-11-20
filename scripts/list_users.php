<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$users = User::whereIn('email', ['admin@example.com','buyer@example.com'])->get();
foreach ($users as $u) {
    echo $u->id . ': ' . $u->email . ' | role=' . ($u->role ?? '[null]') . ' | is_admin=' . ($u->is_admin ? 'true' : 'false') . PHP_EOL;
}

if ($users->isEmpty()) {
    echo "No admin/buyer users found.\n";
}
