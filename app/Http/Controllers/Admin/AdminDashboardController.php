<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Obat;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalPoli'   => Poli::count(),
            'totalDokter' => Dokter::count(),
            'totalPasien' => Pasien::count(),
            'totalObat'   => Obat::count(),
        ]);
    }
}
