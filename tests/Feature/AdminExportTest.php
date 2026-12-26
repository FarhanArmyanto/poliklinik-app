<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_medicine_excel_and_pdf_exports_with_stock_and_price(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        Obat::create([
            'nama_obat' => 'Paracetamol',
            'stok' => 25,
            'satuan' => 'tablet',
            'harga' => 2500,
        ]);
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        Dokter::create([
            'nama_dokter' => 'dr. Contoh',
            'spesialis' => 'Umum',
            'poli_id' => $poli->id,
        ]);
        User::create([
            'nama' => 'Pasien Contoh',
            'no_rm' => 'RM-001',
            'email' => 'pasien@example.com',
            'password' => bcrypt('password'),
            'role' => 'pasien',
        ]);

        $this->actingAs($admin);
        foreach (['dokter', 'pasien', 'obat'] as $type) {
            $this->get(route('admin.export.excel', $type))
                ->assertDownload('data-' . $type . '.xlsx');

            $this->get(route('admin.export.pdf', $type))
                ->assertDownload('data-' . $type . '.pdf')
                ->assertHeader('content-type', 'application/pdf');
        }
    }
}
