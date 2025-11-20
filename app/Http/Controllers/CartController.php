<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Add product to cart (session-based simple cart)
     */
    public function add(Request $request)
    {
        $data = $request->validate([
            'id' => ['required','integer','exists:products,id'],
            'qty' => ['sometimes','integer','min:1']
        ]);

        $id = $data['id'];
        $qty = $data['qty'] ?? 1;

        $cart = session('cart', []);

        // cart structure: [ id => qty, ... ]
        if (isset($cart[$id])) {
            $cart[$id] += $qty;
        } else {
            $cart[$id] = $qty;
        }

        session(['cart' => $cart]);

        // optionally return cart summary
        $count = array_sum($cart);

        return response()->json(['success' => true, 'count' => $count, 'cart' => $cart]);
    }
}
