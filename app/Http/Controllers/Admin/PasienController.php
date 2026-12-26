<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'no_ktp' => 'nullable|string|max:20',
            'no_rm' => 'nullable|string|max:25',
            'password' => 'required|string|min:6',
        ]);
        $validated['role'] = 'pasien';
        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);
        return redirect()->route('admin.pasien.index');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pasien->id,
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'no_ktp' => 'nullable|string|max:20',
            'no_rm' => 'nullable|string|max:25',
            'password' => 'nullable|string|min:6',
        ]);
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }
        $pasien->update($validated);
        return redirect()->route('admin.pasien.index');
    }

    public function destroy(User $pasien)
    {
        $pasien->delete();
        return back();
    }
}
