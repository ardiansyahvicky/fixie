<!doctype html>
<html lang="en">
@extends('welcome')

@section('content')
<div style="max-width:720px;margin:0 auto;padding:14px;font-family:Poppins, system-ui, -apple-system">
  <a href="{{ url('/bag') }}" style="display:inline-block;margin-bottom:12px;color:#111;text-decoration:none">← Kembali ke Keranjang</a>

  <div style="background:#fff;border-radius:10px;padding:12px;box-shadow:0 8px 30px rgba(2,6,23,0.06)">
    <h3>Ringkasan Pesanan</h3>
    <div style="display:grid;gap:8px;margin-top:8px">
      @foreach($items as $it)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px;border-radius:8px;background:#f8fafc">
          <div style="display:flex;gap:8px;align-items:center;min-width:0">
            <img src="{{ $it->product->image ?? '/img/placeholder1.svg' }}" style="width:64px;height:48px;object-fit:cover;border-radius:6px" alt="thumb">
            <div style="min-width:0">
              <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $it->product->title }}</div>
              <div class="muted">Rp {{ number_format($it->product->price,0,',','.') }} × {{ $it->qty }}</div>
            </div>
          </div>
          <div style="font-weight:700">Rp {{ number_format(($it->product->price ?? 0) * $it->qty,0,',','.') }}</div>
        </div>
      @endforeach
    </div>

    <div style="margin-top:12px;padding:12px;border-radius:8px;background:#fff;border:1px solid #e6eef6">
      <div style="display:flex;justify-content:space-between;color:#475569;margin-bottom:6px"><span>Total</span><span>Rp {{ number_format($total,0,',','.') }}</span></div>
    </div>

    <form method="POST" action="{{ route('checkout.cart.store') }}" style="margin-top:14px">
      @csrf
      <input type="hidden" name="payment_method" value="transfer" />
      <label style="display:block;margin-bottom:6px;color:#64748b">Rincian Pembeli</label>
      <input name="name" placeholder="Nama penerima" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <input name="email" type="email" placeholder="Email" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <input name="phone" placeholder="Nomor telepon" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <textarea name="address" placeholder="Alamat lengkap" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px;min-height:96px"></textarea>

      <div style="margin-top:18px;display:flex;gap:12px">
        <button type="submit" style="flex:1;padding:14px;background:#0ea5e9;color:#fff;border-radius:10px;border:none;font-weight:800">PESAN SEMUA</button>
        <a href="{{ url('/bag') }}" style="flex:1;text-align:center;padding:14px;border-radius:10px;background:#fff;border:1px solid #e6eef6;color:#111;text-decoration:none">Kembali</a>
      </div>
    </form>

    <div style="margin-top:14px;color:#94a3b8;font-size:13px">Detail pembayaran dan estimasi pengiriman akan dikirim setelah pesanan dibuat.</div>
  </div>
</div>

@endsection
</html>
