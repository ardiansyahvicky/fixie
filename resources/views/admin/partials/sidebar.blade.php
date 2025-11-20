<aside style="width:260px;background:linear-gradient(180deg,#0f172a 0%,#1e293b 100%);color:#fff;padding:28px 20px;box-shadow:4px 0 12px rgba(0,0,0,0.15);position:fixed;height:100vh;overflow-y:auto">
    <style>
        /* Sidebar scoped CSS */
        .sidebar-nav { display:flex;flex-direction:column;gap:10px;margin-bottom:32px }
        .sidebar-link { display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;text-decoration:none;color:#cbd5e1;font-weight:600;font-size:15px;position:relative;transition:all .18s ease;background:transparent;border-left:3px solid transparent }
        .sidebar-link .icon { font-size:18px }
        .sidebar-link .label { display:inline-block }
        .sidebar-link:hover { color:#fff; background:rgba(255,255,255,0.03); transform:translateY(-2px) }
        .sidebar-link.active { color:#fff;background:linear-gradient(90deg, rgba(255,255,255,0.04), transparent); box-shadow: inset -6px 0 0 rgba(14,165,233,0.06) }
        .sidebar-link.active::before { content:'';position:absolute;left:-8px;top:6px;width:6px;height:36px;border-radius:8px;background:linear-gradient(180deg,#34d3ff,#0ea5e9);box-shadow:0 6px 18px rgba(14,165,233,0.18) }
        .sidebar-link.disabled{opacity:0.6;cursor:not-allowed}
        .logout-btn{width:100%;display:flex;align-items:center;gap:12px;justify-content:center;padding:12px;border-radius:12px;border:none;background:linear-gradient(135deg,#f97368,#ef4444);color:#fff;cursor:pointer;font-weight:700;font-size:15px;transition:all .18s ease;box-shadow:0 18px 40px rgba(239,68,68,0.22)}
        .logout-btn .logout-icon{background:rgba(255,255,255,0.08);padding:6px;border-radius:6px}
    </style>
    <div style="margin-bottom:32px">
        <h1 style="margin:0;font-size:24px;font-weight:800;letter-spacing:-0.5px">FIXIE</h1>
        <p style="margin:4px 0 0;font-size:12px;color:#cbd5e1;text-transform:uppercase;letter-spacing:1px">Admin</p>
    </div>

    @php
        // Compute unread notifications count (guard if migration not applied)
        $unreadCount = 0;
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'is_read')) {
                $unreadCount = \App\Models\Order::where('is_read', false)->count();
            }
        } catch (\Exception $e) {
            $unreadCount = 0;
        }
    @endphp

    <nav class="sidebar-nav" style="display:flex;flex-direction:column;gap:8px;margin-bottom:32px">
        <a href="{{ route('admin.dasboar') }}" class="sidebar-link {{ request()->routeIs('admin.dasboar') ? 'active' : '' }}">
            <span class="icon">📊</span>
            <span class="label">Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <span class="icon">📦</span>
            <span class="label">Products</span>
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <span class="icon">�</span>
            <span class="label">Notifications</span>
            @if($unreadCount)
                <span style="margin-left:auto;background:#ef4444;color:#fff;padding:4px 8px;border-radius:999px;font-weight:700;font-size:12px">{{ $unreadCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="icon">🛒</span>
            <span class="label">Orders</span>

        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="icon">👥</span>
            <span class="label">Users</span>
        </a>
    </nav>

    <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;margin-top:auto">
        <div style="font-size:12px;color:#94a3b8;margin-bottom:12px">LOGGED IN AS</div>
        <div style="font-weight:600;color:#fff;margin-bottom:16px;font-size:14px">{{ Auth::user()->name }}</div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">
            @csrf
            <button type="submit" class="logout-btn" style="width:100%;display:flex;align-items:center;gap:12px;justify-content:center;padding:12px;border-radius:12px;border:none;background:linear-gradient(135deg,#f97368,#ef4444);color:#fff;cursor:pointer;font-weight:700;font-size:15px;transition:all .18s ease;box-shadow:0 18px 40px rgba(239,68,68,0.22)">
                <span class="logout-icon" style="background:rgba(255,255,255,0.08);padding:6px;border-radius:6px">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
