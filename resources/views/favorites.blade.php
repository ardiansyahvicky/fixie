@extends('welcome')

@section('content')
<style>
    .fav-wrap{max-width:1100px;margin:28px auto;padding:18px}
    .fav-hero{display:flex;align-items:center;gap:16px;margin-bottom:18px}
    .fav-hero h1{font-size:30px;margin:0;color:#0f172a}
    .fav-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .fav-card{background:#fff;border-radius:12px;padding:12px;box-shadow:0 10px 30px rgba(2,6,23,0.06);display:flex;flex-direction:column}
    .fav-thumb{height:180px;border-radius:8px;overflow:hidden}
    .fav-thumb img{width:100%;height:100%;object-fit:cover}
    .fav-meta{padding-top:10px;flex:1;display:flex;flex-direction:column}
    .fav-title{font-weight:700;color:#0f172a;margin-bottom:6px}
    .fav-price{color:#ef4444;font-weight:800}
    .fav-actions{display:flex;gap:8px;margin-top:10px}
    @media(max-width:980px){.fav-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:520px){.fav-grid{grid-template-columns:1fr}}
</style>

<div class="fav-wrap">
    <div class="fav-hero">
        <h1>Favorites</h1>
        <p style="color:#64748b;margin:0;">Items you've saved — review, add to bag, or remove.</p>
    </div>

    @if(empty($products) || $products->isEmpty())
        <div style="background:#fff;padding:28px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.06);text-align:center">
            <p style="margin:0;color:#64748b">You don't have any favorites yet. Browse the <a href="/shop" style="color:#0ea5e9">shop</a> and tap the heart to save items.</p>
        </div>
    @else
        <div class="fav-grid" style="margin-top:12px">
            @foreach($products as $p)
                <div class="fav-card" data-id="{{ $p->id }}">
                    <a href="{{ route('product.show', $p) }}" style="text-decoration:none;color:inherit">
                        <div class="fav-thumb"><img src="{{ asset($p->image ?? 'images/fixie-1.jpg') }}" alt="{{ $p->title }}"></div>
                        <div class="fav-meta">
                            <div class="fav-title">{{ \Illuminate\Support\Str::limit($p->title, 60) }}</div>
                            <div class="fav-price">Rp {{ number_format($p->price,0,',','.') }}</div>
                        </div>
                    </a>
                    <div class="fav-actions">
                        <button class="buy" data-id="{{ $p->id }}" style="flex:1;padding:10px;border-radius:8px;background:#0ea5e9;color:#fff;border:none;font-weight:700">Add to bag</button>
                        <button class="fav-remove" data-id="{{ $p->id }}" style="flex:0 0 44px;padding:8px;border-radius:8px;border:1px solid #eef2f7;background:#fff">✕</button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    function csrf(){return document.querySelector('meta[name="csrf-token"]').getAttribute('content');}

    document.querySelectorAll('.fav-remove').forEach(function(btn){
        btn.addEventListener('click', async function(e){
            const id = btn.getAttribute('data-id');
            btn.disabled = true;
            try{
                const res = await fetch('/favorites/toggle', {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf()},body:JSON.stringify({id: id})});
                if (res.ok){
                    // remove card from DOM
                    const card = btn.closest('.fav-card'); if (card) card.remove();
                } else {
                    console.error('failed');
                    btn.disabled = false;
                }
            }catch(err){console.error(err);btn.disabled=false}
        });
    });
});
</script>

@endsection
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Favorites — FIXIE</title>
  <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
</head>
<body>
  <header class="app-header">Favorites</header>
  <main class="container">
    <p class="muted">No favorites yet. Tap the heart icon on a product to save it here.</p>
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
