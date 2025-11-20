@extends('welcome')

@section('content')
<div style="max-width:720px;margin:48px auto;padding:20px">
    <h1 style="margin-bottom:6px">Unggah Bukti Pembayaran</h1>
    <p style="color:#64748b;margin-top:0;margin-bottom:16px">Unggah bukti transfer atau screenshot pembayaran untuk pesanan <strong>#{{ $order->id }}</strong>.</p>

    @if(session('success'))
        <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #86efac;border-radius:10px;margin-bottom:16px;color:#065f46;font-weight:500">✅ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div style="padding:12px 16px;background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;margin-bottom:16px;color:#991b1b;font-weight:500">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 6px 20px rgba(2,6,23,0.06)">
        @if(!empty($order->payment_proof))
            @php $ext = strtolower(pathinfo($order->payment_proof, PATHINFO_EXTENSION) ?? ''); @endphp
            <div style="margin-bottom:14px">
                <strong>File bukti saat ini:</strong>
                <div style="margin-top:8px">
                    @if(in_array($ext, ['jpg','jpeg','png']))
                        <img src="{{ asset(ltrim($order->payment_proof,'/')) }}" alt="Bukti pembayaran" style="max-width:320px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.06)" />
                    @else
                        <a href="{{ asset(ltrim($order->payment_proof,'/')) }}" target="_blank">Lihat file bukti</a>
                    @endif
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('payment.proof.upload', $order) }}" enctype="multipart/form-data">
            @csrf
            <label style="display:block;margin-bottom:8px">Pilih file (jpg, png, pdf) — maks 5MB</label>
            <input type="file" name="payment_proof" accept="image/*,application/pdf" required />
            <div style="margin-top:12px;">
                <button type="submit" style="padding:10px 18px;background:#0ea5e9;color:#fff;border-radius:8px;border:none;font-weight:700">Unggah bukti</button>
                <a href="{{ url('/dasboar') }}" style="margin-left:12px;color:#64748b">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
