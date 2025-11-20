@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:1200px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px">
                <div>
                    <h1 style="margin:0 0 8px;font-size:32px;font-weight:800;color:#0f172a">Products</h1>
                    <p style="margin:0;color:#64748b;font-size:15px">Manage your product inventory</p>
                </div>
                <a href="{{ route('admin.products.create') }}" style="padding:12px 24px;background:linear-gradient(135deg,#10b981,#059669);color:#fff;border-radius:10px;text-decoration:none;font-weight:600;box-shadow:0 4px 12px rgba(16,185,129,0.3);transition:all 0.3s">
                    ➕ Add Product
                </a>
            </div>

            @if(session('success'))
                <div style="padding:14px 18px;background:#ecfdf5;border:1px solid #86efac;border-radius:10px;margin-bottom:20px;color:#065f46;font-weight:500">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div style="background:#fff;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);overflow:hidden">
                <table style="width:100%;border-collapse:collapse">
                    <thead style="background:#f8fafc;border-bottom:2px solid #e2e8f0">
                        <tr style="text-align:left">
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">ID</th>
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">Image</th>
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">Title</th>
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">Price</th>
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">Stock</th>
                            <th style="padding:16px 18px;font-weight:700;color:#0f172a;font-size:13px;text-transform:uppercase;letter-spacing:0.5px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $p)
                        <tr style="border-bottom:1px solid #e2e8f0;transition:background 0.2s">
                            <td style="padding:14px 18px;color:#0f172a;font-weight:600">{{ $p->id }}</td>
                            <td style="padding:14px 18px"><img src="{{ $p->image ? asset(ltrim($p->image,'/')) : asset('img/placeholder1.svg') }}" alt="" style="width:60px;height:40px;object-fit:cover;border-radius:6px"></td>
                            <td style="padding:14px 18px;color:#0f172a;font-weight:500">{{ $p->title }}</td>
                            <td style="padding:14px 18px;color:#0f172a;font-weight:600">Rp {{ number_format($p->price,0,',','.') }}</td>
                            <td style="padding:14px 18px;color:#0f172a;font-weight:600">{{ $p->stock ?? 0 }}</td>
                            <td style="padding:14px 18px">
                                <div style="display:flex;gap:8px">
                                    <a href="{{ route('admin.products.edit', $p) }}" style="padding:6px 12px;background:#0ea5e9;color:#fff;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600;transition:all 0.3s">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline;margin:0" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="padding:6px 12px;background:#ef4444;color:#fff;border:none;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.3s">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
