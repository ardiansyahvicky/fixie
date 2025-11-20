<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bag — FIXIE</title>
  <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
</head>
<body>
  <header class="app-header">Bag</header>
  <main class="container">
    @if(isset($items) && $items->count())
      <div class="cart-list" style="display:grid;gap:12px;">
        @php $total = 0; @endphp
        @foreach($items as $it)
          @php $subtotal = ($it->product->price ?? 0) * ($it->qty ?? 0); $total += $subtotal; @endphp
          <div class="cart-item" data-id="{{ $it->product->id }}" style="background:#fff;padding:12px;border-radius:10px;display:flex;gap:12px;align-items:center;box-shadow:0 6px 14px rgba(2,6,23,0.04);">
            <div style="width:96px;height:72px;flex:0 0 96px;overflow:hidden;border-radius:8px;">
              <img src="{{ $it->product->image ?? '/img/placeholder1.svg' }}" style="width:100%;height:100%;object-fit:cover;" alt="{{ $it->product->title }}" loading="lazy" onerror="this.onerror=null;this.src='/img/placeholder1.svg'">
            </div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $it->product->title }}</div>
              <div class="muted">Rp {{ number_format($it->product->price,0,',','.') }}</div>
              <div style="margin-top:8px;display:flex;gap:8px;align-items:center;max-width:220px;">
                <div class="qty-controls" style="display:flex;align-items:center;background:#f3f4f6;border-radius:8px;padding:4px;">
                  <button class="qty-decrease" aria-label="Decrease" style="border:none;background:transparent;padding:6px;">-</button>
                  <input class="qty-input" type="number" min="1" value="{{ $it->qty }}" style="width:56px;text-align:center;border:none;background:transparent;font-weight:700;">
                  <button class="qty-increase" aria-label="Increase" style="border:none;background:transparent;padding:6px;">+</button>
                </div>
                <button class="remove-item" style="border:none;background:#fee2e2;color:#b91c1c;padding:8px 10px;border-radius:8px;font-weight:700">Remove</button>
              </div>
            </div>
            <div style="text-align:right;min-width:120px;">
              <div class="muted">Subtotal</div>
              <div style="font-weight:700">Rp {{ number_format($subtotal,0,',','.') }}</div>
            </div>
          </div>
        @endforeach

        <div style="background:#fff;padding:12px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 6px 14px rgba(2,6,23,0.04);">
          <div style="font-weight:700">Total</div>
          <div style="font-weight:700;color:#0ea5e9">Rp <span id="cart-total">{{ number_format($total,0,',','.') }}</span></div>
        </div>

        <div style="display:flex;gap:12px;">
          <a href="/shop" class="btn" style="flex:1;text-align:center;padding:12px;border-radius:10px;background:#fff;border:1px solid #e5e7eb;color:#111;text-decoration:none">Continue shopping</a>
          <a id="checkout-btn" href="/checkout/cart" class="btn" style="flex:1;padding:12px;border-radius:10px;background:#0ea5e9;color:#fff;border:none;font-weight:700;text-align:center;display:inline-block">Proceed to checkout</a>
        </div>
      </div>
    @else
      <p class="muted">Keranjang kosong. Tambahkan produk dari toko untuk melihatnya di sini.</p>
    @endif
  </main>

  <script>
    // CSRF token for fetch
    const csrf = '{{ csrf_token() }}';

    function toNumber(v){ return parseInt(String(v).replace(/[^0-9]/g,'')) || 0 }

    document.addEventListener('click', function(e){
      // decrease
      if (e.target.matches('.qty-decrease')){
        const row = e.target.closest('.cart-item');
        const input = row.querySelector('.qty-input');
        const id = row.dataset.id;
        let v = Math.max(1, parseInt(input.value || 1) - 1);
        input.value = v;
        updateQty(id, v, row);
      }

      if (e.target.matches('.qty-increase')){
        const row = e.target.closest('.cart-item');
        const input = row.querySelector('.qty-input');
        const id = row.dataset.id;
        let v = Math.max(1, parseInt(input.value || 1) + 1);
        input.value = v;
        updateQty(id, v, row);
      }

      if (e.target.matches('.remove-item')){
        const row = e.target.closest('.cart-item');
        const id = row.dataset.id;
        if (!confirm('Hapus item dari keranjang?')) return;
        fetch('/bag/remove', {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
          body: JSON.stringify({id: id})
        }).then(r=>r.json()).then(data=>{
          if (data.success){
            row.remove();
            recalcTotal();
            if (!document.querySelector('.cart-item')){
              location.reload();
            }
          } else {
            alert(data.message || 'Could not remove item');
          }
        }).catch(()=>alert('Network error'));
      }
    });

    // allow manual input changes
    document.addEventListener('change', function(e){
      if (e.target.matches('.qty-input')){
        const row = e.target.closest('.cart-item');
        const id = row.dataset.id;
        let v = parseInt(e.target.value || 1);
        if (isNaN(v) || v < 1) v = 1;
        e.target.value = v;
        updateQty(id, v, row);
      }
    });

    function updateQty(id, qty, row){
      fetch('/bag/update', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
        body: JSON.stringify({id: id, qty: qty})
      }).then(r=>r.json()).then(data=>{
        if (data.success){
          // update subtotal in row
          const priceText = row.querySelector('.muted').textContent || '';
          const price = toNumber(priceText);
          const sub = price * qty;
          // find subtotal element (closest right column)
          const subtotalEl = row.querySelector('div[style*="text-align:right"] div:nth-child(2)') || null;
          if (subtotalEl) subtotalEl.textContent = 'Rp ' + sub.toLocaleString('id-ID');
          recalcTotal();
        } else {
          alert(data.message || 'Could not update quantity');
        }
      }).catch(()=>alert('Network error'));
    }

    function recalcTotal(){
      let total = 0;
      document.querySelectorAll('.cart-item').forEach(row=>{
        const priceText = row.querySelector('.muted').textContent || '';
        const price = toNumber(priceText);
        const qty = parseInt(row.querySelector('.qty-input').value || 1);
        total += price * qty;
      });
      const el = document.getElementById('cart-total');
      if (el) el.textContent = total.toLocaleString('id-ID');
    }

    // checkout button is a normal link to /checkout/cart
  </script>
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
