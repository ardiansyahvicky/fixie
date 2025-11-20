<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition()
    {
        $titles = [
            'Fulbike size 52 FLKR good spec',
            'RetroSpec harper fixie bike',
            'Bianchi pista nero SS',
            'Tsunami custom sepeda Fixie SNM 4130 700c',
            'Fixie urban commuter 42cm',
            'Fixed gear classic 50cm',
        ];

        return [
            'title' => $this->faker->randomElement($titles),
            // store price in cents or integer rupiah
            'price' => $this->faker->numberBetween(1500000, 9000000),
            'badge' => $this->faker->boolean(20) ? '-20%' : ($this->faker->boolean(10) ? 'NEW' : null),
            'image' => null,
            'rating' => $this->faker->randomFloat(1, 0, 5),
        ];
    }
}
