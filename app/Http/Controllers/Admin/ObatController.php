<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Menampilkan daftar obat.
     */
    public function index()
    {
        $obats = Obat::all();

        return view('admin.obat.index', compact('obats'));
    }

    /**
     * Menampilkan form tambah obat.
     */
    public function create()
    {
        return view('admin.obat.create');
    }

    /**
     * Menyimpan obat baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok'      => 'required|integer|min:0',
            'harga'     => 'required|numeric|min:0',
            'satuan'    => 'required|string|max:50',
        ]);

        Obat::create($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit obat.
     */
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);

        return view('admin.obat.edit', compact('obat'));
    }

    /**
     * Memperbarui data obat.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok'      => 'required|integer|min:0',
            'harga'     => 'required|numeric|min:0',
            'satuan'    => 'required|string|max:50',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Menghapus data obat.
     */
    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Obat berhasil dihapus.');
    }
}
