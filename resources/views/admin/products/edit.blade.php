@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:600px">
            <div style="margin-bottom:32px">
                <h1 style="margin:0 0 8px;font-size:32px;font-weight:800;color:#0f172a">Edit Product</h1>
                <p style="margin:0;color:#64748b;font-size:15px">Update product details</p>
            </div>

            @if($errors->any())
                <div style="padding:14px 18px;background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;margin-bottom:20px;color:#991b1b">
                    ❌ Please fix the errors below
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" style="background:#fff;padding:28px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06)">
                @csrf
                @method('PUT')

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Product Title *</label>
                    <input name="title" value="{{ old('title', $product->title) }}" style="width:100%;padding:11px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;transition:border 0.3s" required>
                    @error('title') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Price (IDR) *</label>
                    <input name="price" type="number" value="{{ old('price', $product->price) }}" style="width:100%;padding:11px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;transition:border 0.3s" required>
                    @error('price') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Badge</label>
                    <input name="badge" value="{{ old('badge', $product->badge) }}" style="width:100%;padding:11px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;transition:border 0.3s">
                    @error('badge') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Rating</label>
                    <input name="rating" type="number" step="0.1" min="0" max="5" value="{{ old('rating', $product->rating) }}" style="width:100%;padding:11px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;transition:border 0.3s">
                    @error('rating') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Stock</label>
                    <input name="stock" type="number" value="{{ old('stock', $product->stock ?? 0) }}" style="width:100%;padding:11px 14px;border:1px solid #e2e8f0;border-radius:8px;font-size:14px;transition:border 0.3s" placeholder="e.g., 10">
                    @error('stock') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom:20px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Current Image</label>
                    @if($product->image)
                        <img src="{{ asset(ltrim($product->image,'/')) }}" alt="" style="width:120px;height:80px;object-fit:cover;border-radius:8px;display:block;margin-bottom:10px">
                    @else
                        <img src="{{ asset('img/placeholder1.svg') }}" alt="" style="width:120px;height:80px;object-fit:cover;border-radius:8px;display:block;margin-bottom:10px">
                    @endif
                </div>

                <div style="margin-bottom:28px">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-weight:600;font-size:14px">Replace Image</label>
                    <input name="image" type="file" accept="image/*" style="width:100%;padding:11px 14px;border:2px dashed #cbd5e1;border-radius:8px;font-size:14px;cursor:pointer;transition:border 0.3s">
                    <p style="margin:8px 0 0;color:#64748b;font-size:13px">JPG, PNG (Max 2MB) - Leave blank to keep current image</p>
                    @error('image') <span style="color:#ef4444;font-size:12px">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex;gap:12px">
                    <button type="submit" style="padding:12px 28px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border:none;border-radius:10px;font-weight:600;cursor:pointer;transition:all 0.3s;box-shadow:0 4px 12px rgba(59,130,246,0.3)">
                        💾 Save Changes
                    </button>
                    <a href="{{ route('admin.products.index') }}" style="padding:12px 28px;background:#e5e7eb;color:#0f172a;border-radius:10px;text-decoration:none;font-weight:600;transition:all 0.3s">
                        ✖️ Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit product</title>
    <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
    <style>form input, form textarea { width:100%; padding:8px; margin-bottom:8px; }</style>
</head>
<body>
    <header class="app-header">Edit product #{{ $product->id }}</header>
    <main class="container">
        <form method="POST" action="{{ url('/admin/products/'.$product->id) }}">
            @csrf
            @method('PUT')
            <label>Title</label>
            <input name="title" value="{{ $product->title }}" />
            <label>Price (integer)</label>
            <input name="price" value="{{ $product->price }}" />
            <label>Badge</label>
            <input name="badge" value="{{ $product->badge }}" />
            <label>Image (URL)</label>
            <input name="image" value="{{ $product->image }}" />
            <label>Rating (0-5)</label>
            <input name="rating" value="{{ $product->rating }}" />
            <button type="submit" class="buy">Update</button>
        </form>
    </main>
</body>
</html>
