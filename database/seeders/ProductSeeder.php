<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Remove existing demo products to keep seeder idempotent for this demo
        Product::query()->delete();

        // Create 8 demo products and assign a real-looking fixie bike image from Unsplash
        // Uses the Unsplash Source endpoint to hotlink search results for "fixie bike".
        // Note: requires internet access in the browser to load images.
        for ($i = 1; $i <= 8; $i++) {
            $unsplash = 'https://source.unsplash.com/600x400/?fixie,bike&sig=' . $i;
            Product::factory()->create([
                'image' => $unsplash,
            ]);
        }
    }
}
