<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Obat;
use App\Models\User;
use App\Exports\TableExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function excel(string $type)
    {
        [$title, $headers, $rows] = $this->data($type);

        return Excel::download(new TableExport($headers, $rows), $title . '.xlsx');
    }

    public function pdf(string $type)
    {
        [$title, $headers, $rows] = $this->data($type);

        return Pdf::loadView('exports.print', compact('title', 'headers', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download($title . '.pdf');
    }

    private function data(string $type): array
    {
        return match ($type) {
            'dokter' => [
                'data-dokter',
                ['Nama', 'Spesialis', 'No. HP', 'Poli'],
                Dokter::with('poli')->get()->map(fn ($item) => [
                    $item->nama_dokter,
                    $item->spesialis,
                    $item->no_hp,
                    $item->poli?->nama_poli,
                ])->all(),
            ],
            'pasien' => [
                'data-pasien',
                ['Nama', 'No. RM', 'No. HP', 'Alamat'],
                User::where('role', 'pasien')->get()->map(fn ($item) => [
                    $item->nama,
                    $item->no_rm,
                    $item->no_hp,
                    $item->alamat,
                ])->all(),
            ],
            'obat' => [
                'data-obat',
                ['Nama Obat', 'Stok', 'Satuan', 'Harga'],
                Obat::all()->map(fn ($item) => [
                    $item->nama_obat,
                    $item->stok,
                    $item->satuan,
                    $item->harga,
                ])->all(),
            ],
            default => throw new \InvalidArgumentException('Jenis data ekspor tidak valid.'),
        };
    }
}
