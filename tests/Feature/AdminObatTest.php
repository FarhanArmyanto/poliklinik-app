<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminObatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_a_medicine(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'stok' => 10,
            'satuan' => 'tablet',
            'harga' => 1500,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.obat.index'))
            ->assertOk()
            ->assertSee(route('admin.obat.edit', $obat->id));

        $this->get(route('admin.obat.edit', $obat->id))
            ->assertOk()
            ->assertSee('name="satuan"', false)
            ->assertSee('value="tablet"', false);

        $this->put(route('admin.obat.update', $obat->id), [
            'nama_obat' => 'Paracetamol 500mg',
            'stok' => 20,
            'satuan' => 'strip',
            'harga' => 3000,
        ])
            ->assertRedirect(route('admin.obat.index'))
            ->assertSessionHas('success', 'Data obat berhasil diperbarui.');

        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'nama_obat' => 'Paracetamol 500mg',
            'stok' => 20,
            'satuan' => 'strip',
            'harga' => 3000,
        ]);
    }
}
