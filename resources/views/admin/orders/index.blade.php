@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:1200px">
            <div style="margin-bottom:24px">
                <h1 style="margin:0 0 6px;font-size:28px;font-weight:800;color:#0f172a">Orders</h1>
                <p style="margin:0;color:#64748b;font-size:14px">Recent orders (demo)</p>
            </div>

            <div style="background:#fff;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);padding:18px">
                @if($orders->isEmpty())
                    <div style="color:#64748b;padding:40px;text-align:center">No orders yet.</div>
                @else
                    <table style="width:100%;border-collapse:collapse">
                        <thead style="background:#f8fafc;border-bottom:2px solid #e2e8f0">
                            <tr>
                                <th style="padding:12px;text-align:left">Order #</th>
                                <th style="padding:12px;text-align:left">Items</th>
                                <th style="padding:12px;text-align:left">Total</th>
                                <th style="padding:12px;text-align:left">Buyer</th>
                                <th style="padding:12px;text-align:left">Placed</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($orders as $o)
                            <tr style="border-bottom:1px solid #e8eef6">
                                <td style="padding:12px">#{{ $o->id }}</td>
                                <td style="padding:12px">
                                    @foreach($o->items as $it)
                                        <div style="font-weight:600">{{ $it->product?->title ?? 'Product #' . $it->product_id }} x {{ $it->quantity }}</div>
                                    @endforeach
                                </td>
                                <td style="padding:12px">Rp {{ number_format($o->total,0,',','.') }}</td>
                                <td style="padding:12px">{{ $o->name }}<br><small style="color:#64748b">{{ $o->email }}</small></td>
                                <td style="padding:12px">{{ $o->created_at->format('Y-m-d H:i') }}</td>
                                <td style="padding:12px;white-space:nowrap">
                                    @if(!$o->is_read)
                                        <form action="{{ route('admin.orders.read', $o) }}" method="POST" style="display:inline">
                                            @csrf
                                            <button type="submit" style="padding:6px 10px;background:#0ea5e9;color:#fff;border-radius:6px;border:none;font-weight:700">Mark read</button>
                                        </form>
                                    @else
                                        <span style="padding:6px 10px;background:#e5e7eb;color:#64748b;border-radius:6px;font-weight:600">Read</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div style="margin-top:12px">{{ $orders->links() }}</div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
