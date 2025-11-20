@extends('welcome')

@section('content')
<div style="max-width:420px;margin:0 auto;padding:16px;font-family:Poppins, system-ui, -apple-system">
    <a href="{{ url()->previous() }}" style="display:inline-block;margin-bottom:12px;color:#111;text-decoration:none">← Kembali</a>

    <div style="background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 8px 30px rgba(2,6,23,0.06)">
        <img src="{{ asset(ltrim($product->image,'/')) }}" alt="{{ $product->title }}" style="width:100%;height:260px;object-fit:cover;display:block" />
        <div style="padding:14px">
            <h2 style="font-style:italic;margin:0 0 6px;color:#0f172a">{{ $product->title }}</h2>
            <div style="color:#ef4444;font-weight:800;font-size:20px;margin-bottom:8px">RP {{ number_format($product->price,0,',','.') }}</div>
            <p style="color:#475569;font-size:14px;line-height:1.5">{{ $product->description ?? 'Deskripsi produk belum tersedia. Tambahkan deskripsi di admin.' }}</p>

            <div style="display:flex;gap:8px;margin-top:12px">
                @for($i=0;$i<3;$i++)
                    <div style="flex:1;background:#f8fafc;border-radius:8px;padding:6px;display:flex;align-items:center;justify-content:center">
                        <img src="{{ asset(ltrim($product->image,'/')) }}" alt="thumb" style="width:100%;height:64px;object-fit:cover;border-radius:6px" />
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <div style="position:fixed;left:12px;right:12px;bottom:14px;display:flex;gap:12px;align-items:center">
        <a href="{{ url('/bag') }}" style="flex:0 0 56px;background:#fff;border-radius:10px;padding:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(2,6,23,0.06);text-decoration:none;color:#0ea5e9">
            🛒
        </a>
        <a href="{{ route('checkout.show', $product) }}" style="flex:1;background:#0ea5e9;color:#fff;border-radius:10px;padding:14px 18px;text-align:center;text-decoration:none;font-weight:800;box-shadow:0 12px 28px rgba(14,165,233,0.18)">Buat Pesanan</a>
    </div>
</div>
@endsection
