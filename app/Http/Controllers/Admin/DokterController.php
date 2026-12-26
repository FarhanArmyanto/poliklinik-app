<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;   // ✅ WAJIB
use App\Models\Poli;     // ✅ WAJIB
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('poli')->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::all();
        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'poli_id' => 'required|exists:poli,id',
        ]);

        Dokter::create($request->only([
            'nama_dokter',
            'spesialis',
            'no_hp',
            'poli_id',
        ]));

        return redirect()->route('admin.dokter.index');
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::all();
        return view('admin.dokter.edit', compact('dokter','polis'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'poli_id' => 'required|exists:poli,id',
        ]);
        $dokter->update($validated);
        return redirect()->route('admin.dokter.index');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return back();
    }
}

