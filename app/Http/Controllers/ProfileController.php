<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /** Pilihan avatar pixel (emoji). */
    public const AVATARS = ['🌸', '🍰', '🥐', '🍓', '🧁', '🍞', '🍪', '🐰'];

    public function edit()
    {
        $user = request()->user();
        $stats = [
            'orders' => $user->orders()->count(),
            'spent' => $user->orders()->whereNotIn('status', ['cancelled'])->sum('total'),
        ];

        return view('profile.edit', [
            'user' => $user,
            'stats' => $stats,
            'avatars' => self::AVATARS,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:200'],
            'avatar' => ['required', 'in:'.implode(',', self::AVATARS)],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'phone' => 'telepon',
            'address' => 'alamat',
            'avatar' => 'avatar',
        ]);

        $user->update($data);

        return back()->with('status', 'Profil berhasil disimpan 🌸');
    }
}
