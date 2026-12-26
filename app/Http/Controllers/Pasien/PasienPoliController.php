<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Poli;
use App\Models\JadwalPeriksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PasienPoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();
        $jadwals = JadwalPeriksa::with('dokter.poli')
            ->where('aktif', true)
            ->get();

        return view('pasien.daftar', [
            'user' => request()->user(),
            'polis' => $polis,
            'jadwals' => $jadwals,
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => ['required', 'exists:poli,id'],
            'id_jadwal' => [
                'required',
                Rule::exists('jadwal_periksa', 'id')->where('aktif', true),
            ],
            'keluhan' => ['required', 'string', 'max:1000'],
        ]);

        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($validated['id_jadwal']);
        if ((string) $jadwal->dokter->poli_id !== (string) $validated['id_poli']) {
            return back()
                ->withErrors(['id_jadwal' => 'Jadwal tidak sesuai dengan poli yang dipilih.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated) {
            $nomorAntrian = (int) DaftarPoli::where('id_jadwal', $validated['id_jadwal'])
                ->whereDate('created_at', today())
                ->max('no_antrian') + 1;

            DaftarPoli::create([
                'id_pasien' => $request->user()->id,
                'id_jadwal' => $validated['id_jadwal'],
                'keluhan' => $validated['keluhan'],
                'no_antrian' => $nomorAntrian,
            ]);
        });

        return redirect()
            ->route('pasien.riwayat')
            ->with('success', 'Pendaftaran berhasil.');
    }

    public function history(Request $request)
    {
        $pendaftarans = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('pasien.riwayat', compact('pendaftarans'));
    }

    public function show(Request $request, DaftarPoli $daftarPoli)
    {
        $pendaftaran = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id_pasien', $request->user()->id)
            ->whereHas('periksas')
            ->findOrFail($daftarPoli->id);

        $periksa = $pendaftaran->periksas->sortByDesc('tgl_periksa')->first();

        return view('pasien.riwayat-detail', compact('pendaftaran', 'periksa'));
    }
}
