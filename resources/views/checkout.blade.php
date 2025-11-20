<!doctype html>
<html lang="en">
@extends('welcome')

@section('content')
<div style="max-width:420px;margin:0 auto;padding:14px;font-family:Poppins, system-ui, -apple-system">
  <a href="{{ url()->previous() }}" style="display:inline-block;margin-bottom:12px;color:#111;text-decoration:none">← Checkout</a>

  <div style="background:#fff;border-radius:10px;padding:12px;box-shadow:0 8px 30px rgba(2,6,23,0.06)">
    <div style="display:flex;gap:12px;align-items:center">
      <img src="{{ asset(ltrim($product->image,'/')) }}" alt="thumb" style="width:84px;height:64px;object-fit:cover;border-radius:8px" />
      <div>
        <div style="font-weight:800;color:#0f172a">{{ $product->title }}</div>
        <div style="color:#475569;font-size:13px">RP {{ number_format($product->price,0,',','.') }}</div>
      </div>
    </div>

    <div style="margin-top:12px;padding:10px;border-radius:8px;background:#f8fafc">
      <div style="display:flex;justify-content:space-between;color:#475569;margin-bottom:6px"><span>Harga</span><span>Rp {{ number_format($product->price,0,',','.') }}</span></div>
      <div style="display:flex;justify-content:space-between;color:#475569;margin-bottom:6px"><span>Ongkos kirim</span><span>Rp 25.000</span></div>
      <div style="display:flex;justify-content:space-between;color:#475569"><span>Asuransi Pengiriman</span><span>Rp 10.000</span></div>
    </div>

    <form method="POST" action="{{ route('checkout.store', $product) }}" style="margin-top:14px">
      @csrf
      <input type="hidden" name="payment_method" value="transfer" />
      <label style="display:block;margin-bottom:6px;color:#64748b">Rincian Pembeli</label>
      <input name="name" placeholder="Nama penerima" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <input name="email" type="email" placeholder="Email" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <input name="phone" placeholder="Nomor telepon" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px" />
      <textarea name="address" placeholder="Alamat lengkap" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;margin-bottom:8px;min-height:96px"></textarea>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
        <label style="color:#64748b">Jumlah</label>
        <input type="number" name="qty" value="1" min="1" style="width:80px;padding:8px;border-radius:8px;border:1px solid #e6eef6;text-align:center" />
      </div>

      <div style="margin-top:18px">
        <button type="submit" style="width:100%;padding:14px;background:#0ea5e9;color:#fff;border-radius:10px;border:none;font-weight:800">PESAN SEKARANG</button>
      </div>
    </form>

    <div style="margin-top:14px;color:#94a3b8;font-size:13px">Detail pembayaran dan estimasi pengiriman akan dikirim setelah pesanan dibuat.</div>
  </div>
</div>

@endsection

        <div style="display:flex;gap:12px">
          <button type="submit" class="buy">Place Order</button>
          <a href="{{ url('/dasboar') }}" style="display:inline-block;padding:10px 14px;border-radius:8px;background:#fff;border:1px solid #e6e6e6;text-decoration:none;color:#111">Continue shopping</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
