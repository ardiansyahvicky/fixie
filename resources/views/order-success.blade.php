@extends('welcome')

@section('content')
<div style="max-width:920px;margin:24px auto;padding:0 12px;display:flex;gap:20px;align-items:flex-start;font-family:Poppins, system-ui">
  <!-- Left visual column (mobile-first will stack) -->
  <div style="flex:1;display:none;min-height:360px;background:linear-gradient(180deg,#06b6d4,#0ea5e9);border-radius:14px;padding:24px;color:#fff;align-self:stretch">
    <h2 style="margin-top:12px">Thank you!</h2>
    <p style="opacity:0.95">Pesanan Anda telah diterima. Tim kami akan memproses pesanan dan mengirimkan detail pengiriman.</p>
  </div>

  <!-- Main card -->
  <div style="flex:0 0 420px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 20px rgba(2,6,23,0.06)">
    @php
      $isModel = is_object($order);
      if ($isModel) {
        $item = $order->items->first();
        $productTitle = $item && $item->product ? $item->product->title : ($item->product_id ? 'Product #' . $item->product_id : 'Product');
        $qty = $item->quantity ?? 1;
        $total = $order->total;
        $name = $order->name;
        $address = $order->address;
        $payment = $order->payment_method;
        $paymentProof = $order->payment_proof ?? null;
        $created = $order->created_at ? $order->created_at->format('d F Y') : null;
      } else {
        $productTitle = $order['product_title'] ?? '—';
        $qty = $order['qty'] ?? 1;
        $total = $order['total'] ?? 0;
        $name = $order['name'] ?? null;
        $address = $order['address'] ?? null;
        $payment = $order['payment_method'] ?? null;
        $paymentProof = $order['payment_proof'] ?? null;
        $created = null;
      }

      // Simple generated tracking (demo)
      $tracking = $isModel ? ('JNE' . str_pad($order->id, 9, '0', STR_PAD_LEFT)) : ('JNE' . rand(100000000,999999999));
    @endphp

    <h2 style="margin:0 0 6px;font-size:20px;color:#0f172a">Terima kasih, {{ $name ?? 'Pembeli' }} ✅</h2>
    <p style="margin:0 0 12px;color:#64748b">Pesanan Anda berhasil dibuat pada {{ $created ?? now()->format('d F Y') }}.</p>

    <div style="display:flex;gap:12px;align-items:center">
      <img src="{{ $isModel && $item && $item->product ? asset(ltrim($item->product->image ?? '/images/fixie-1.jpg','/')) : asset('images/fixie-1.jpg') }}" alt="thumb" style="width:96px;height:76px;object-fit:cover;border-radius:8px" />
      <div>
        <div style="font-weight:800;color:#0f172a">{{ $productTitle }}</div>
        <div style="color:#475569;font-size:14px">Rp {{ number_format($total,0,',','.') }}</div>
        <div style="color:#94a3b8;font-size:13px;margin-top:6px">Nomor Resi: <strong style="color:#0f172a">{{ $tracking }}</strong></div>
      </div>
    </div>

    <div style="margin-top:14px;padding:12px;border-radius:8px;background:#f8fafc">
      <div style="font-weight:700;color:#0f172a;margin-bottom:6px">Detail pengiriman</div>
      <div style="color:#475569;font-size:14px">{{ $address ?? 'Alamat tidak tersedia' }}</div>
      <div style="margin-top:8px;color:#475569;font-size:13px">Kurir: JNE Reguler · Estimasi tiba: 3-4 hari kerja</div>
    </div>

    <div style="margin-top:14px">
      <div style="display:flex;justify-content:space-between;color:#64748b;margin-bottom:6px"><span>Subtotal</span><span>Rp {{ number_format($total,0,',','.') }}</span></div>
      <div style="display:flex;justify-content:space-between;color:#64748b;margin-bottom:6px"><span>Ongkos kirim</span><span>Rp 25.000</span></div>
      <div style="display:flex;justify-content:space-between;color:#64748b"><span>Asuransi Pengiriman</span><span>Rp 10.000</span></div>
    </div>

    <div style="margin-top:12px;padding:12px;border-radius:8px;background:#fff;border:1px solid #eef2f7;text-align:center;font-weight:800;color:#0f172a">Total Rp {{ number_format((int)$total + 25000 + 10000,0,',','.') }}</div>

    <div style="display:flex;gap:10px;margin-top:14px">
      @if(empty($paymentProof))
        @if($isModel)
          <a href="{{ route('payment.proof.form', $order) }}" style="flex:1;padding:12px;background:#0ea5e9;color:#fff;border-radius:8px;text-align:center;text-decoration:none;font-weight:700">Unggah Bukti Pembayaran</a>
        @else
          <a href="#" style="flex:1;padding:12px;background:#0ea5e9;color:#fff;border-radius:8px;text-align:center;text-decoration:none;font-weight:700">Unggah Bukti Pembayaran</a>
        @endif
      @else
        <a href="{{ asset(ltrim($paymentProof,'/')) }}" target="_blank" style="flex:1;padding:12px;background:#06b6d4;color:#fff;border-radius:8px;text-align:center;text-decoration:none;font-weight:700">Lihat Bukti</a>
      @endif

      <a href="{{ url('/dasboar') }}" style="flex:1;padding:12px;background:#fff;color:#0f172a;border-radius:8px;text-align:center;text-decoration:none;font-weight:700;border:1px solid #e6eef6">Lanjut belanja</a>
    </div>
  </div>
</div>

@endsection
