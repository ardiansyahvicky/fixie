@extends('welcome')

@section('content')
<div style="display:flex;min-height:100vh;font-family:Inter, -apple-system, system-ui">
    @include('admin.partials.sidebar')

    <main style="margin-left:260px;flex:1;background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);padding:40px;min-height:100vh">
        <div style="max-width:1200px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
                <div>
                    <h1 style="margin:0 0 6px;font-size:28px;font-weight:800;color:#0f172a">Users</h1>
                    <p style="margin:0;color:#64748b;font-size:14px">List of registered users</p>
                </div>
            </div>

            @if(session('success'))
                <div style="padding:12px 16px;background:#ecfdf5;border:1px solid #86efac;border-radius:10px;margin-bottom:16px;color:#065f46;font-weight:500">✅ {{ session('success') }}</div>
            @endif

            <div style="background:#fff;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.06);overflow:hidden">
                <table style="width:100%;border-collapse:collapse">
                    <thead style="background:#f8fafc;border-bottom:2px solid #e2e8f0">
                        <tr style="text-align:left">
                            <th style="padding:12px 16px;font-weight:700;color:#0f172a;font-size:13px">ID</th>
                            <th style="padding:12px 16px;font-weight:700;color:#0f172a;font-size:13px">Name</th>
                            <th style="padding:12px 16px;font-weight:700;color:#0f172a;font-size:13px">Email</th>
                            <th style="padding:12px 16px;font-weight:700;color:#0f172a;font-size:13px">Role</th>
                            <th style="padding:12px 16px;font-weight:700;color:#0f172a;font-size:13px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $u)
                        <tr style="border-bottom:1px solid #e8eef6">
                            <td style="padding:12px 16px">{{ $u->id }}</td>
                            <td style="padding:12px 16px">{{ $u->name }}</td>
                            <td style="padding:12px 16px">{{ $u->email }}</td>
                            <td style="padding:12px 16px">{{ $u->role ?? ($u->is_admin ? 'admin' : 'buyer') }}</td>
                            <td style="padding:12px 16px">
                                <form action="{{ route('admin.users.update', $u) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" style="padding:6px;border-radius:6px;border:1px solid #e5e7eb">
                                        <option value="buyer" {{ ($u->role ?? '') === 'buyer' ? 'selected' : '' }}>Buyer</option>
                                        <option value="admin" {{ ($u->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" style="margin-left:8px;padding:6px 10px;border-radius:6px;border:none;background:#0ea5e9;color:#fff;font-weight:600;cursor:pointer">Save</button>
                                </form>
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
