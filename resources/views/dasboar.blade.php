<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FIXIE — Dasboar</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
</head>
<body>
    <header class="app-header">FIXIE</header>

    <main class="container">
        <section class="products">
            @if(isset($products) && $products->count())
                {{-- Show up to 4 products to match the design --}}
                @foreach($products as $product)
                <article class="card">
                    <a href="{{ route('product.show', $product) }}" class="card-link" style="text-decoration:none;color:inherit;display:block">
                        <div class="thumb" style="position:relative">
                            <button class="fav-toggle" data-id="{{ $product->id }}" title="Simpan ke favorites" style="position:absolute;right:10px;top:10px;background:rgba(255,255,255,0.9);border:none;padding:6px 8px;border-radius:10px;font-size:14px;cursor:pointer">{{ in_array($product->id, session('favorites', [])) ? '❤' : '♡' }}</button>
                            @if($product->badge)
                                <div class="badge">{{ $product->badge }}</div>
                            @endif
                            <img src="{{ asset($product->image ?? 'default.jpg') }}" class="card-img-top p-2" alt="{{ $product->title }}" loading="lazy" onerror="this.onerror=null;this.src='/img/placeholder1.svg'">
                        </div>
                        <div class="meta">
                            <div class="info-row">
                                <div class="rating">★★★★★ <span class="muted">({{ round($product->rating,0) }})</span></div>
                                <div class="muted">Stock: 12</div>
                            </div>
                            <h3 class="title">{{ $product->title }}</h3>
                            <div class="price">Rp {{ number_format($product->price,0,',','.') }}</div>
                        </div>
                    </a>
                    <div style="padding:0 16px 16px">
                        <div class="actions">
                            <button class="buy" data-id="{{ $product->id }}">BELI</button>
                        </div>
                    </div>
                </article>
                @endforeach
            @else
                <p>Tidak ada produk untuk ditampilkan.</p>
            @endif
        </section>
    </main>

    <nav class="bottom-nav" role="navigation" aria-label="Main navigation">
        <a class="nav-item active" href="{{ url('/dasboar') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span>Home</span>
        </a>
        <a class="nav-item" href="{{ url('/shop') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 6h18v13H3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span>Shop</span>
        </a>
        <a class="nav-item" href="{{ url('/bag') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6 7l1 11h10l1-11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <span>Bag</span>
        </a>
        <a class="nav-item" href="{{ url('/favorites') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.35-9-7.5C1 10 4 6 8 6c2.18 0 3.5 1.5 4 2.5.5-1 1.82-2.5 4-2.5 4 0 7 4 5 7.5-2 3.15-9 7.5-9 7.5z" stroke="currentColor" stroke-width="1"/></svg>
            <span>Fav</span>
        </a>
        <a class="nav-item" href="{{ url('/profile') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.2"/></svg>
            <span>Profile</span>
        </a>
    </nav>

    <script src="{{ asset('js/dasboar.js') }}"></script>
</body>
</html>
