<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * Show unread orders as notifications for admin.
     */
    public function index(Request $request)
    {
        // If the migration hasn't been run, show an empty list and a message
        if (!Schema::hasColumn('orders', 'is_read')) {
            $unread = 0;
            $orders = collect();
            $missing = true;
        } else {
            $missing = false;
            $orders = \App\Models\Order::with('items')
                ->where('is_read', false)
                ->orderBy('created_at','desc')
                ->get();
            $unread = $orders->count();
        }

        return view('admin.notifications.index', compact('orders','unread','missing'));
    }

    /**
     * Mark all unread orders as read.
     */
    public function markAllRead(Request $request)
    {
        if (!Schema::hasColumn('orders', 'is_read')) {
            return redirect()->route('admin.notifications.index')->with('error', 'Database column `is_read` not found. Please run migrations.');
        }

        \App\Models\Order::where('is_read', false)->update(['is_read' => true]);

        return redirect()->route('admin.notifications.index')->with('success', 'All notifications marked as read');
    }
}
