<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_dapat_menambah_mahasiswa(): void
    {
        // Membuat user untuk pengujian
        $user = User::factory()->create();

        // Membuat data program studi
        $prodi = Prodi::create([
            'nama' => 'Sistem Informasi'
        ]);

        // Mengirim data mahasiswa
        $response = $this->actingAs($user)->post('/mahasiswa', [
            'prodi_id' => $prodi->id,
            'nim' => '2024100',
            'nama' => 'Andi',
            'ipk' => 3.5,
        ]);

        // Memastikan diarahkan ke halaman mahasiswa
        $response->assertRedirect('/mahasiswa');

        // Memastikan data tersimpan di database
        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '2024100'
        ]);
    }
}
