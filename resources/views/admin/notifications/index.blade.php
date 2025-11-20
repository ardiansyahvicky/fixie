@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:1200px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
                <div>
                    <h1 style="margin:0 0 6px;font-size:28px;font-weight:800;color:#0f172a">Notifications</h1>
                    <p style="margin:0;color:#64748b;font-size:14px">Recent order notifications for admins</p>
                </div>
                <div>
                    <form method="POST" action="{{ route('admin.notifications.mark_all_read') }}">
                        @csrf
                        <button type="submit" style="padding:10px 14px;background:#0ea5e9;color:#fff;border-radius:10px;font-weight:600;border:none">Mark all as read</button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #86efac;border-radius:10px;margin-bottom:16px;color:#065f46;font-weight:500">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div style="padding:12px 16px;background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;margin-bottom:16px;color:#991b1b;font-weight:500">⚠️ {{ session('error') }}</div>
            @endif

            <div style="background:#fff;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);padding:18px">
                @if(!empty($missing) && $missing)
                    <div style="color:#64748b;padding:40px;text-align:center">Notifications are not available because the database migration for <code>is_read</code> is not applied. Run <code>php artisan migrate</code>.</div>
                @else
                    @if($orders->isEmpty())
                        <div style="color:#64748b;padding:40px;text-align:center">No new notifications.</div>
                    @else
                        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px">
                            @foreach($orders as $o)
                                <li style="padding:12px;border-radius:10px;border:1px solid #eef2ff;display:flex;align-items:center;justify-content:space-between">
                                    <div>
                                        <div style="font-weight:700">Order #{{ $o->id }} — {{ $o->name }}</div>
                                        <div style="color:#6b7280;font-size:13px">{{ $o->email }} • {{ $o->phone }} • {{ $o->created_at->diffForHumans() }}</div>
                                        <div style="margin-top:6px;color:#374151;font-size:14px">Items: {{ $o->items->pluck('product_id')->map(fn($id) => \App\Models\Product::find($id)?->title ?? 'Product') ->implode(', ') }}</div>
                                    </div>
                                    <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
                                        <div style="font-weight:700">Rp {{ number_format($o->total,0,',','.') }}</div>
                                        <form method="POST" action="{{ route('admin.orders.read', $o) }}">
                                            @csrf
                                            <button type="submit" style="padding:8px 12px;background:#10b981;color:#fff;border-radius:8px;border:none;font-weight:600">Mark read</button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
