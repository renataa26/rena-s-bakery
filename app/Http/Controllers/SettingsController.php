<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings.edit', ['user' => request()->user()]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], [
            'current_password' => 'password saat ini',
            'password' => 'password baru',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('status', 'Password berhasil diganti 🔐');
    }

    public function updatePreferences(Request $request)
    {
        $data = $request->validate([
            'promo_opt_in' => ['nullable', 'boolean'],
        ]);

        $request->user()->update(['promo_opt_in' => $request->boolean('promo_opt_in')]);

        return back()->with('status', 'Preferensi disimpan.');
    }

    public function destroyAccount(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [], ['password' => 'password']);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Akun dihapus. Terima kasih sudah mampir 💔');
    }
}
