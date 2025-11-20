<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use Illuminate\Http\Request as HttpRequest;

class OrderController extends Controller
{
    /**
     * Show checkout page for a single product
     */
    public function checkout(Product $product)
    {
        return view('checkout', compact('product'));
    }

    /**
     * Process order (simple demo - just redirect to success)
     */
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'qty' => 'required|integer|min:1',
            'payment_method' => 'required|string|in:transfer,cod',
        ]);

        // Persist order and items to database
        try {
            \DB::beginTransaction();

            $order = \App\Models\Order::create([
                'user_id' => auth()->id(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'total' => $data['qty'] * $product->price,
                // New orders are unread by default so admins can be notified
                'is_read' => false,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['qty'],
                'price' => $product->price,
            ]);

            \DB::commit();

            // store last order id in session for success page
            session()->put('last_order_id', $order->id);
            return redirect('/order-success');
        } catch (\Exception $e) {
            \DB::rollBack();
            // fallback to session-based demo if DB write fails
            session()->put('last_order', [
                'product_id' => $product->id,
                'product_title' => $product->title,
                'qty' => $data['qty'],
                'total' => $data['qty'] * $product->price,
                'name' => $data['name'],
                'payment_method' => $data['payment_method'],
            ]);
            return redirect('/order-success')->with('error', 'Could not save order to database, saved in session instead');
        }
    }

    /**
     * Show order success page
     */
    public function success()
    {
        // Prefer DB-backed order id stored in session
        $lastId = session('last_order_id');
        if ($lastId) {
            $order = Order::with('items.product')->find($lastId);
            if (!$order) {
                // fallback to session-stored array
                $order = session('last_order');
            }
        } else {
            $order = session('last_order');
        }

        if (!$order) {
            return redirect('/dasboar');
        }

        return view('order-success', compact('order'));
    }

    /**
     * Show upload form for payment proof for an order.
     */
    public function paymentProofForm(Order $order)
    {
        // Basic authorization: allow if owner or guest order (no user_id) or admin
        $user = Auth::user();
        if ($order->user_id && (!$user || ($user->id !== $order->user_id && (!$user->is_admin)))) {
            abort(403);
        }

        return view('payment-proof', compact('order'));
    }

    /**
     * Accept and store payment proof file upload.
     */
    public function uploadPaymentProof(Request $request, Order $order)
    {
        $user = Auth::user();
        if ($order->user_id && (!$user || ($user->id !== $order->user_id && (!$user->is_admin)))) {
            abort(403);
        }

        $data = $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $file = $request->file('payment_proof');
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $dir = public_path('payments');
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
        $file->move($dir, $name);

        $order->payment_proof = '/payments/' . $name;
        $order->save();

        return redirect()->route('payment.proof.form', $order)->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    /**
     * Show checkout page for items currently in session cart
     */
    public function checkoutCart(HttpRequest $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/bag')->with('error', 'Keranjang kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect($cart)->map(function($qty, $id) use ($products) {
            $p = $products->get($id);
            if (!$p) return null;
            return (object)[ 'product' => $p, 'qty' => $qty ];
        })->filter();

        $total = 0;
        foreach ($items as $it) {
            $total += ($it->product->price ?? 0) * ($it->qty ?? 0);
        }

        return view('checkout-cart', compact('items','total'));
    }

    /**
     * Store order for items in session cart
     */
    public function storeCart(HttpRequest $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'payment_method' => 'required|string|in:transfer,cod',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/bag')->with('error', 'Keranjang kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        try {
            \DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'total' => 0,
                'is_read' => false,
            ]);

            $total = 0;
            foreach ($cart as $id => $qty) {
                $p = $products->get($id);
                if (!$p) continue;
                $price = $p->price;
                $order->items()->create([
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'price' => $price,
                ]);
                $total += $price * $qty;
            }

            $order->total = $total;
            $order->save();

            \DB::commit();

            // clear cart
            session()->forget('cart');
            session()->put('last_order_id', $order->id);

            return redirect('/order-success');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect('/bag')->with('error', 'Gagal menyimpan pesanan: ' . $e->getMessage());
        }
    }
}
