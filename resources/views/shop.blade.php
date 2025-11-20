@extends('welcome')

@section('content')
<style>
  /* Shop specific overrides for a modern, elegant look */
  .shop-wrap{max-width:1200px;margin:28px auto;padding:18px}
  .shop-hero{display:flex;align-items:center;gap:20px;margin-bottom:18px}
  .shop-hero h1{font-size:34px;margin:0;color:#06283D}
  .shop-hero p{margin:0;color:#6b7280}

  .shop-grid{display:grid;grid-template-columns:1fr 300px;gap:28px}
  .product-list{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}

  /* Card tweaks to match site design */
  .shop-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 12px 30px rgba(2,6,23,0.06);border:1px solid rgba(2,6,23,0.04);display:flex;flex-direction:column}
  .shop-card .thumb{height:200px;background:linear-gradient(180deg,rgba(0,0,0,0.02),transparent);display:flex;align-items:center;justify-content:center}
  .shop-card .thumb img{width:100%;height:100%;object-fit:cover}
  .shop-card .body{padding:14px 16px;flex:1}
  .shop-card .title{font-weight:700;color:#0f172a;margin-bottom:8px}
  .shop-card .price{color:#ef4444;font-weight:800;font-size:16px}
  .shop-card .actions{padding:12px 16px}
  .shop-card:hover{transform:translateY(-6px);transition:all .18s ease}

  .filters{position:sticky;top:24px;background:linear-gradient(180deg,#fff,#fbfdff);padding:16px;border-radius:12px;box-shadow:0 8px 24px rgba(2,6,23,0.06);border:1px solid rgba(2,6,23,0.03)}

  /* Responsive */
  @media(max-width:980px){
    .product-list{grid-template-columns:repeat(2,1fr)}
    .shop-grid{grid-template-columns:1fr}
    .filters{position:relative;margin-top:12px}
  }
  @media(max-width:520px){
    .product-list{grid-template-columns:1fr}
    .shop-hero h1{font-size:26px}
  }

  /* Pagination center */
  .pagination{display:flex;justify-content:center;padding:18px}
</style>

<div class="shop-wrap">
  <div class="shop-hero">
    <div>
      <h1>Shop</h1>
      <p>Explore our curated selection — modern frames, quality components, and local favorites.</p>
    </div>
    <div style="margin-left:auto;align-self:flex-end">
      <a href="/dasboar" style="text-decoration:none;color:#0ea5e9;font-weight:700">Back to home</a>
    </div>
  </div>

  <div class="shop-grid">
    <div>
      <div class="product-list">
        @foreach($products as $product)
          <div class="shop-card">
            <a href="{{ route('product.show', $product) }}" style="text-decoration:none;color:inherit;display:block">
              <div class="thumb" style="position:relative">
                <button class="fav-toggle" data-id="{{ $product->id }}" title="Simpan ke favorites" style="position:absolute;right:10px;top:10px;background:rgba(255,255,255,0.95);border:none;padding:6px 8px;border-radius:10px;font-size:14px;cursor:pointer">{{ in_array($product->id, session('favorites', [])) ? '❤' : '♡' }}</button>
                <img src="{{ asset($product->image ?? 'images/fixie-1.jpg') }}" alt="{{ $product->title }}">
              </div>
              <div class="body">
                <div class="title">{{ \Illuminate\Support\Str::limit($product->title, 60) }}</div>
                <div class="price">Rp {{ number_format($product->price,0,',','.') }}</div>
              </div>
            </a>
            <div class="actions">
              <button class="buy" data-id="{{ $product->id }}">Beli</button>
            </div>
          </div>
        @endforeach
      </div>

      <div class="pagination">{{ $products->links() }}</div>
    </div>

    <aside>
      <div class="filters">
        <h3 style="margin:0 0 8px">Filters</h3>
        <div style="color:#64748b;font-size:14px;margin-bottom:12px">Refine by category, price range, or rating.</div>

        <div style="margin-bottom:10px">
          <label style="display:block;font-weight:700;margin-bottom:6px">Kategori</label>
          <select style="width:100%;padding:8px;border-radius:8px;border:1px solid #eef2f7">
            <option>All</option>
            <option>Frames</option>
            <option>Wheels</option>
            <option>Accessories</option>
          </select>
        </div>

        <div style="margin-bottom:10px">
          <label style="display:block;font-weight:700;margin-bottom:6px">Harga</label>
          <input type="range" min="0" max="10000000" style="width:100%" />
        </div>

        <div style="display:flex;gap:8px;margin-top:8px">
          <button style="flex:1;padding:10px;border-radius:10px;border:1px solid #e6eef6;background:#fff">Reset</button>
          <button style="flex:1;padding:10px;border-radius:10px;border:none;background:#0ea5e9;color:#fff">Apply</button>
        </div>
      </div>
    </aside>
  </div>
</div>

@endsection
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shop — FIXIE</title>
  <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
</head>
<body>
  <header class="app-header">Shop</header>
  <main class="container">
    <p class="muted">This is the shop page placeholder. Integrate product filters, categories and a product listing here.</p>
  </main>
  <nav class="bottom-nav" role="navigation" aria-label="Main navigation">
    <a class="{{ Request::is('dasboar') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/dasboar') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Home</span>
    </a>
    <a class="{{ Request::is('shop') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/shop') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 6h18v13H3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Shop</span>
    </a>
    <a class="{{ Request::is('bag') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/bag') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6 7l1 11h10l1-11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Bag</span>
    </a>
    <a class="{{ Request::is('favorites') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/favorites') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.35-9-7.5C1 10 4 6 8 6c2.18 0 3.5 1.5 4 2.5.5-1 1.82-2.5 4-2.5 4 0 7 4 5 7.5-2 3.15-9 7.5-9 7.5z" stroke="currentColor" stroke-width="1"/></svg>
      <span>Fav</span>
    </a>
    <a class="{{ Request::is('profile') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/profile') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.2"/></svg>
      <span>Profile</span>
    </a>
  </nav>
</body>
</html>
