<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DasboarController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BagController;

Route::get('/', function () {
    return view('welcome');
});

// Provide /welcome URL (some devs browse to /welcome directly)
Route::get('/welcome', function () {
    return view('welcome');
});

// Signup page (simple demo view)
Route::get('/signup', function () {
    return view('signup');
});

// Handle signup POST - validate, create user, login and redirect
Route::post('/signup', function (Request $request) {
    $data = $request->validate([
        'name' => ['required','string','max:255'],
        'email' => ['required','email','max:255','unique:users,email'],
        'password' => ['required','string','confirmed','min:6'],
    ]);

    // The User model has a 'password' => 'hashed' cast which will hash on assignment,
    // so assign the plain password here and let the model cast handle hashing.
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $data['password'],
    ]);

    Auth::login($user);

    // After successful registration, redirect the user to the sign-in page.
    // If you prefer to keep the user logged in immediately, change this to
    // `return redirect('/welcome');` or another authenticated route.
    return redirect('/signin');
});

// Simple sign-in page (frontend-only demo)
Route::get('/signin', function () {
    return view('signin');
});

// Handle sign-in POST (simple auth)
Route::post('/signin', function (Request $request) {
    $data = $request->validate([
        'email' => ['required','email'],
        'password' => ['required','string']
    ]);

    if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
        $request->session()->regenerate();
        // Prefer role field if present
        $user = Auth::user();
        if (($user->role ?? null) === 'admin' || ($user->is_admin ?? false)) {
            return redirect('/admin/products');
        }
        return redirect('/dasboar');
    }

    return back()->with('error','Credentials not recognized');
});

// Simple logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/signin');
})->name('logout');

// Dasboar (demo page)
Route::get('/dasboar', [DasboarController::class, 'index']);

// Accept common spellings/typos and redirect to the canonical /dasboar route
Route::redirect('/dashboard', '/dasboar');
Route::redirect('/dashboar', '/dasboar');

// Redirect /admin to admin products index
Route::redirect('/admin', '/admin/products');

// Basic pages for app features (placeholders)
use App\Models\Product;
Route::get('/shop', function () {
    $products = Product::orderBy('id','desc')->paginate(12);
    return view('shop', compact('products'));
});
Route::get('/bag', [BagController::class, 'index']);
// Bag update/remove endpoints (AJAX-friendly)
Route::post('/bag/update', [BagController::class, 'update'])->name('bag.update');
Route::post('/bag/remove', [BagController::class, 'remove'])->name('bag.remove');

// Favorites - read from session and show products
Route::get('/favorites', function () {
    $ids = session('favorites', []);
    $products = [];
    if (!empty($ids)) {
        $products = \App\Models\Product::whereIn('id', $ids)->get();
    }
    return view('favorites', compact('products'));
});

// Toggle favorite (AJAX)
Route::post('/favorites/toggle', function (Illuminate\Http\Request $request) {
    $id = (int) $request->input('id');
    if (!$id) return response()->json(['success' => false], 400);
    $favorites = session('favorites', []);
    if (in_array($id, $favorites)) {
        $favorites = array_values(array_filter($favorites, fn($v) => $v !== $id));
        session(['favorites' => $favorites]);
        return response()->json(['success' => true, 'status' => 'removed']);
    }
    $favorites[] = $id;
    session(['favorites' => $favorites]);
    return response()->json(['success' => true, 'status' => 'added']);
});

Route::view('/profile', 'profile');

// Cart API
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

// Checkout / order routes
use App\Http\Controllers\OrderController;

// Cart-based checkout (from /bag) - keep this BEFORE the single-product route so
// the literal path /checkout/cart isn't captured by the /checkout/{product} wildcard.
Route::get('/checkout/cart', [OrderController::class, 'checkoutCart'])->name('checkout.cart.show');
Route::post('/checkout/cart', [OrderController::class, 'storeCart'])->name('checkout.cart.store');

// Single-product checkout (existing)
Route::get('/checkout/{product}', [OrderController::class, 'checkout'])->name('checkout.show');

// Product detail (frontend) - simple show page and link to checkout
Route::get('/product/{product}', function (Product $product) {
    return view('product', compact('product'));
})->name('product.show');

// Checkout form POST (store order)
Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');

// Payment proof upload routes
Route::get('/orders/{order}/payment-proof', [OrderController::class, 'paymentProofForm'])->name('payment.proof.form');
Route::post('/orders/{order}/payment-proof', [OrderController::class, 'uploadPaymentProof'])->name('payment.proof.upload');
Route::get('/order-success', [OrderController::class, 'success'])->name('order.success');

// Admin product CRUD (protected by admin check middleware)
Route::prefix('admin')->middleware(['check.admin'])->group(function(){
    // Admin dashboard (simple)
    Route::get('dasboar', function(){
        return view('admin.dasboar');
    })->name('admin.dasboar');

    Route::get('products', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.products.index');
    Route::get('products/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('admin.products.create');
    Route::post('products', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.products.store');
    Route::get('products/{product}/edit', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('products/{product}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('admin.products.destroy');

    // Admin orders (simple demo list)
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
    Route::post('orders/{order}/read', [\App\Http\Controllers\Admin\OrderController::class, 'markRead'])->name('admin.orders.read');

    // Notifications (admins see unread orders here)
    Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('admin.notifications.index');
    Route::post('notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllRead'])->name('admin.notifications.mark_all_read');

    // Admin users (list & role update)
    Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::put('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
});
