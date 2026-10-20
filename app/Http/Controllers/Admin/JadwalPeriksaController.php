<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPeriksa;
use App\Models\Dokter;
use Illuminate\Http\Request;

class JadwalPeriksaController extends Controller
{
    /**
     * Menampilkan semua jadwal periksa.
     */
    public function index()
    {
        $jadwals = JadwalPeriksa::with('dokter')->get();

        return view('admin.jadwal-periksa.index', compact('jadwals'));
    }

    /**
     * Menampilkan form tambah jadwal.
     */
    public function create()
    {
        $dokters = Dokter::all();

        return view('admin.jadwal-periksa.create', compact('dokters'));
    }

    /**
     * Menyimpan jadwal baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_dokter'  => 'required|exists:dokters,id',
            'hari'       => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'  => 'required|date_format:H:i',
            'jam_selesai'=> 'required|date_format:H:i|after:jam_mulai',
            'aktif'      => 'required|boolean',
        ]);

        JadwalPeriksa::create($validated);

        return redirect()
            ->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail jadwal.
     */
    public function show($id)
    {
        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($id);

        return view('admin.jadwal-periksa.show', compact('jadwal'));
    }

    /**
     * Menampilkan form edit jadwal.
     */
    public function edit($id)
    {
        $jadwal = JadwalPeriksa::findOrFail($id);
        $dokters = Dokter::all();

        return view('admin.jadwal-periksa.edit', compact('jadwal', 'dokters'));
    }

    /**
     * Memperbarui jadwal.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_dokter'   => 'required|exists:dokters,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'aktif'       => 'required|boolean',
        ]);

        $jadwal = JadwalPeriksa::findOrFail($id);
        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal.
     */
    public function destroy($id)
    {
        $jadwal = JadwalPeriksa::findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil dihapus.');
    }
}
