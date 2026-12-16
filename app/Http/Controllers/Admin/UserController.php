<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if($user->is(auth()->user()), 422, 'Peran akun admin yang sedang dipakai tidak dapat diubah.');

        $data = $request->validate([
            'role' => ['required', Rule::in(['customer', 'admin', 'driver'])],
        ]);

        if ($user->hasRole('admin') && $data['role'] !== 'admin'
            && User::where(function ($query) {
                $query->where('role', 'admin')->orWhere('is_admin', true);
            })->count() <= 1) {
            return back()->withErrors(['role' => 'Toko harus memiliki setidaknya satu admin.']);
        }

        $user->update([
            'role' => $data['role'],
            'is_admin' => $data['role'] === 'admin',
        ]);

        return back()->with('status', 'Peran '.$user->name.' diperbarui menjadi '.$data['role'].'.');
    }
}
