<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'badge',
        'image',
        'rating',
        'stock',
    ];

    protected $casts = [
        'price' => 'integer',
        'rating' => 'float',
        'stock' => 'integer',
    ];
}
