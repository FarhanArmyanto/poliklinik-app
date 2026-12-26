<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'no_ktp' => ['nullable', 'string', 'max:20'],
            'password_lama' => ['required_with:password_baru', 'current_password'],
            'password_baru' => ['nullable', 'required_with:password_lama', Password::min(6)],
            'password_baru_confirmation' => ['required_with:password_baru', 'same:password_baru'],
        ]);

        $passwordChanged = !empty($validated['password_baru']);

        $user->fill([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'alamat' => $validated['alamat'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'no_ktp' => $validated['no_ktp'] ?? null,
        ]);

        if ($passwordChanged) {
            $user->password = Hash::make($validated['password_baru']);
        }

        $user->save();

        return back()->with(
            'success',
            $passwordChanged ? 'Password berhasil diubah.' : 'Profil berhasil diperbarui.'
        );
    }
}
