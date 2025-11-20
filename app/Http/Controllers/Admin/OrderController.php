<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Show a simple list of recent orders (demo: uses session-stored last_order)
     */
    public function index(Request $request)
    {
        // Read orders from DB (most recent first)
        $orders = \App\Models\Order::with('items')->orderBy('created_at','desc')->paginate(20);
        // Only query unread count when the column exists (migration may not have been run)
        if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'is_read')) {
            $unread = \App\Models\Order::where('is_read', false)->count();
        } else {
            $unread = 0;
        }

        return view('admin.orders.index', compact('orders','unread'));
    }

    /**
     * Mark an order as read (admin action)
     */
    public function markRead(\App\Models\Order $order)
    {
        // Guard: only set is_read if column exists
        if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'is_read')) {
            $order->is_read = true;
            $order->save();
            return redirect()->route('admin.orders.index')->with('success','Order marked as read');
        }

        return redirect()->route('admin.orders.index')->with('error', 'Database column `is_read` not found. Please run migrations.');
    }
}
