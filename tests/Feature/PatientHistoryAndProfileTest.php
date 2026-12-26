<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Dokter;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientHistoryAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_sees_their_registration_and_completed_exam_details(): void
    {
        [$patient, $registration, $medicine] = $this->createRegistration();
        $periksa = Periksa::create([
            'id_daftar_poli' => $registration->id,
            'tgl_periksa' => now(),
            'catatan' => 'Istirahat yang cukup.',
            'biaya_periksa' => 152000,
        ]);
        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat' => $medicine->id,
        ]);
        $olderRegistration = $registration->replicate();
        $olderRegistration->no_antrian = 2;
        $olderRegistration->created_at = now()->subDay();
        $olderRegistration->save();

        $this->actingAs($patient)
            ->get(route('pasien.riwayat'))
            ->assertOk()
            ->assertSee('Poli Umum')
            ->assertSee('dr. Contoh')
            ->assertSee('Sudah diperiksa')
            ->assertSee(route('pasien.riwayat.show', $registration))
            ->assertSeeInOrder(['>1</td>', '>2</td>']);

        $this->get(route('pasien.riwayat.show', $registration))
            ->assertOk()
            ->assertSee('Istirahat yang cukup.')
            ->assertSee('Paracetamol')
            ->assertSee('152.000');
    }

    public function test_patient_cannot_open_another_patients_exam_details(): void
    {
        [$patient] = $this->createRegistration();
        [, $otherRegistration] = $this->createRegistration();
        Periksa::create([
            'id_daftar_poli' => $otherRegistration->id,
            'tgl_periksa' => now(),
            'catatan' => 'Rahasia pasien lain.',
            'biaya_periksa' => 150000,
        ]);

        $this->actingAs($patient)
            ->get(route('pasien.riwayat.show', $otherRegistration))
            ->assertNotFound();
    }

    public function test_patient_registration_is_saved_with_a_daily_queue_number(): void
    {
        [$patient, $registration, , $jadwal, $poli] = $this->createRegistration();

        $this->actingAs($patient)
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $poli->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Demam',
            ])
            ->assertRedirect(route('pasien.riwayat'));

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => $registration->no_antrian + 1,
        ]);
    }

    public function test_patient_must_supply_the_correct_current_password_to_change_it(): void
    {
        $patient = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.com',
            'password' => Hash::make('password-lama'),
            'role' => 'pasien',
        ]);

        $this->actingAs($patient)
            ->put(route('pasien.profile.update'), [
                'nama' => $patient->nama,
                'email' => $patient->email,
                'password_lama' => 'salah',
                'password_baru' => 'password-baru',
                'password_baru_confirmation' => 'password-baru',
            ])
            ->assertSessionHasErrors('password_lama');

        $this->put(route('pasien.profile.update'), [
            'nama' => $patient->nama,
            'email' => $patient->email,
            'password_lama' => 'password-lama',
            'password_baru' => 'password-baru',
            'password_baru_confirmation' => 'tidak-sama',
        ])->assertSessionHasErrors('password_baru_confirmation');

        $this->put(route('pasien.profile.update'), [
            'nama' => $patient->nama,
            'email' => $patient->email,
            'password_lama' => 'password-lama',
            'password_baru' => 'password-baru',
            'password_baru_confirmation' => 'password-baru',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Password berhasil diubah.');

        $this->assertTrue(Hash::check('password-baru', $patient->fresh()->password));
    }

    private function createRegistration(): array
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $dokter = Dokter::create([
            'nama_dokter' => 'dr. Contoh',
            'spesialis' => 'Umum',
            'poli_id' => $poli->id,
        ]);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'aktif' => true,
        ]);
        $patient = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien-' . uniqid() . '@example.com',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);
        $registration = DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
        $medicine = Obat::create([
            'nama_obat' => 'Paracetamol',
            'stok' => 10,
            'satuan' => 'tablet',
            'harga' => 2000,
        ]);

        return [$patient, $registration, $medicine, $jadwal, $poli];
    }
}
