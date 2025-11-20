<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class BagController extends Controller
{
    /**
     * Show cart contents stored in session
     */
    public function index(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            $items = collect();
        } else {
            // load products and attach qty
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
            $items = collect($cart)->map(function($qty, $id) use ($products) {
                $p = $products->get($id);
                if (!$p) return null;
                return (object)[
                    'product' => $p,
                    'qty' => $qty,
                ];
            })->filter();
        }

        return view('bag', ['items' => $items]);
    }

    /**
     * Update cart item quantity (expects JSON or form post)
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => ['required','integer','exists:products,id'],
            'qty' => ['required','integer','min:1']
        ]);

        $cart = session('cart', []);
        $id = (int) $data['id'];
        $qty = (int) $data['qty'];

        if (isset($cart[$id])) {
            $cart[$id] = $qty;
            session(['cart' => $cart]);
            return response()->json(['success' => true, 'cart' => $cart]);
        }

        return response()->json(['success' => false, 'message' => 'Item not in cart'], 404);
    }

    /**
     * Remove an item from the cart
     */
    public function remove(Request $request)
    {
        $data = $request->validate([
            'id' => ['required','integer','exists:products,id']
        ]);

        $cart = session('cart', []);
        $id = (int) $data['id'];

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
            return response()->json(['success' => true, 'cart' => $cart]);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }
}
