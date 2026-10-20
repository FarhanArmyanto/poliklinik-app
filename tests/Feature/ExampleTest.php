<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_user_can_register_and_login_with_patient_data(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'alamat' => 'Bandung',
            'no_hp' => '081234567890',
            'no_ktp' => '1234567890123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'nama' => 'Budi Santoso',
            'role' => 'pasien',
        ]);

        $this->assertTrue(auth()->attempt([
            'email' => 'budi@example.com',
            'password' => 'password123',
        ]));
    }

    public function test_admin_can_login(): void
    {
        $this->seed();

        $response = $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs(
            User::where('email', 'admin@gmail.com')->first()
        );

        $dashboardResponse = $this->get('/');
        $dashboardResponse->assertRedirect('/admin/dashboard');
    }

    public function test_admin_can_create_doctor_with_required_fields(): void
    {
        $admin = User::create([
            'nama' => 'Admin Utama',
            'email' => 'admin2@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $poli = \App\Models\Poli::create([
            'nama_poli' => 'Umum',
            'keterangan' => 'Poli umum',
        ]);

        $this->actingAs($admin)
            ->post('/admin/dokter', [
                'nama_dokter' => 'Dr. Budi',
                'spesialis' => 'Umum',
                'no_hp' => '08926277252',
                'poli_id' => $poli->id,
            ])
            ->assertRedirect('/admin/dokter');

        $this->assertDatabaseHas('dokters', [
            'nama_dokter' => 'Dr. Budi',
            'spesialis' => 'Umum',
            'no_hp' => '08926277252',
            'poli_id' => $poli->id,
        ]);

        $this->actingAs($admin)
            ->get('/admin/dokter')
            ->assertOk()
            ->assertSeeText('Dr. Budi')
            ->assertSeeText('Umum');
    }
}
