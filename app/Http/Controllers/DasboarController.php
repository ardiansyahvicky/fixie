<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DasboarController extends Controller
{
    /**
     * Show the dasboar page.
     */
    public function index()
    {
    // Fetch products (simple demo); show only 4 items here as requested.
    // For larger lists consider using paginate() and a proper UI for navigation.
    $products = Product::orderBy('id','desc')->take(8)->get();

    return view('dasboar', compact('products'));
    }
}
