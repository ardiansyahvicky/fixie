<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id','desc')->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Update user (simple: change role between 'buyer' and 'admin')
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:buyer,admin'
        ]);

        $user->role = $data['role'];
        $user->is_admin = ($data['role'] === 'admin');
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated');
    }
}
