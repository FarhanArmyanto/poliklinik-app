<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJadwalPeriksaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_create_a_jadwal_periksa(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $poli = Poli::create([
            'nama_poli' => 'Umum',
            'keterangan' => 'Poli umum',
        ]);

        $dokter = Dokter::create([
            'nama_dokter' => 'Dr. Budi',
            'spesialis' => 'Umum',
            'poli_id' => $poli->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-periksa.index'))
            ->assertOk()
            ->assertSee('Manajemen Jadwal Periksa')
            ->assertSee('Belum ada jadwal periksa.');

        $this->get(route('admin.jadwal-periksa.create'))
            ->assertOk()
            ->assertSee('Dr. Budi');

        $this->post(route('admin.jadwal-periksa.store'), [
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'aktif' => '1',
        ])
            ->assertRedirect(route('admin.jadwal-periksa.index'));

        $jadwal = JadwalPeriksa::firstOrFail();

        $this->assertDatabaseHas('jadwal_periksa', [
            'id' => $jadwal->id,
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'aktif' => 1,
        ]);

        $this->get(route('admin.jadwal-periksa.index'))
            ->assertOk()
            ->assertSee('Dr. Budi')
            ->assertSee('Senin');

        $this->get(route('admin.jadwal-periksa.edit', $jadwal->id))
            ->assertOk()
            ->assertSee('name="jam_mulai"', false);

        $this->get(route('admin.jadwal-periksa.show', $jadwal->id))
            ->assertOk()
            ->assertSee('Dr. Budi');
    }
}
