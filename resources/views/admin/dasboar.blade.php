


 
@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:1200px">
            <div style="margin-bottom:40px">
                <h1 style="margin:0 0 8px;font-size:32px;font-weight:800;color:#0f172a">Dashboard</h1>
                <p style="margin:0;color:#64748b;font-size:15px">Welcome back, {{ Auth::user()->name }}! 👋</p>
            </div>

            <!-- Stats Cards -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin-bottom:40px">
                <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);border-top:4px solid #0ea5e9;transition:all 0.3s">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start">
                        <div>
                            <p style="margin:0;color:#64748b;font-size:13px;text-transform:uppercase;letter-spacing:0.5px;font-weight:600">Total Products</p>
                            <div style="font-size:32px;font-weight:800;color:#0f172a;margin:12px 0">{{ \App\Models\Product::count() }}</div>
                        </div>
                        <div style="font-size:32px">📦</div>
                    </div>
                </div>

                <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);border-top:4px solid #10b981;transition:all 0.3s">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start">
                        <div>
                            <p style="margin:0;color:#64748b;font-size:13px;text-transform:uppercase;letter-spacing:0.5px;font-weight:600">Total Users</p>
                            <div style="font-size:32px;font-weight:800;color:#0f172a;margin:12px 0">{{ \App\Models\User::count() }}</div>
                        </div>
                        <div style="font-size:32px">👥</div>
                    </div>
                </div>

                <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);border-top:4px solid #f59e0b;transition:all 0.3s">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start">
                        <div>
                            <p style="margin:0;color:#64748b;font-size:13px;text-transform:uppercase;letter-spacing:0.5px;font-weight:600">Shop Status</p>
                            <div style="font-size:32px;font-weight:800;color:#0f172a;margin:12px 0">🟢 Live</div>
                        </div>
                        <div style="font-size:32px">🛍️</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="background:#fff;padding:28px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06)">
                <h2 style="margin:0 0 16px;font-size:18px;font-weight:700;color:#0f172a">Quick Actions</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
                    <a href="{{ route('admin.products.index') }}" style="padding:14px;background:linear-gradient(135deg,#0ea5e9,#06b6d4);color:#fff;border-radius:10px;text-decoration:none;font-weight:600;text-align:center;transition:all 0.3s;box-shadow:0 4px 12px rgba(14,165,233,0.3)">
                        📦 View Products
                    </a>
                    <a href="{{ route('admin.products.create') }}" style="padding:14px;background:linear-gradient(135deg,#10b981,#059669);color:#fff;border-radius:10px;text-decoration:none;font-weight:600;text-align:center;transition:all 0.3s;box-shadow:0 4px 12px rgba(16,185,129,0.3)">
                        ➕ Add Product
                    </a>
                    <button disabled style="padding:14px;background:#e5e7eb;color:#9ca3af;border-radius:10px;border:none;font-weight:600;text-align:center;cursor:not-allowed">
                        🛒 View Orders
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    /* Scoped styles for admin dashboard */
    .sidebar-nav { display:flex;flex-direction:column;gap:10px;margin-bottom:32px }
    .sidebar-link {
        display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;text-decoration:none;color:#cbd5e1;font-weight:600;font-size:15px;position:relative;transition:all .18s ease;background:transparent;border-left:3px solid transparent
    }
    .sidebar-link .icon { font-size:18px }
    .sidebar-link .label { display:inline-block }
    .sidebar-link:hover { color:#fff; background:rgba(255,255,255,0.03); transform:translateY(-2px) }

    /* Active item with cyan accent stripe and subtle glow */
    .sidebar-link.active { color:#fff;background:linear-gradient(90deg, rgba(255,255,255,0.04), transparent); box-shadow: inset -6px 0 0 rgba(14,165,233,0.06) }
    .sidebar-link.active::before {
        content:'';position:absolute;left:-8px;top:6px;width:6px;height:36px;border-radius:8px;background:linear-gradient(180deg,#34d3ff,#0ea5e9);box-shadow:0 6px 18px rgba(14,165,233,0.18)
    }

    .sidebar-link.disabled{opacity:0.6;cursor:not-allowed}

    .logout-btn{width:100%;display:flex;align-items:center;gap:12px;justify-content:center;padding:12px;border-radius:12px;border:none;background:linear-gradient(135deg,#f97368,#ef4444);color:#fff;cursor:pointer;font-weight:700;font-size:15px;transition:all .18s ease;box-shadow:0 18px 40px rgba(239,68,68,0.22)}
    .logout-btn .logout-icon{background:rgba(255,255,255,0.08);padding:6px;border-radius:6px}

    a:hover { opacity: 0.95 }
    button:not(:disabled):hover { transform: translateY(-2px) }
</style>
@endsection
