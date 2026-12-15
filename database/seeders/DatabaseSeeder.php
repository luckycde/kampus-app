<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $si = \App\Models\Prodi::create(['nama' => 'Sistem Informasi']);
        $ti = \App\Models\Prodi::create(['nama' => 'Teknik Informatika']);

        \App\Models\Mahasiswa::create([
            'prodi_id' => $si->id,
            'nim' => '2024001',
            'nama' => 'Budi',
            'ipk' => 3.75,
        ]);


        \App\Models\Mahasiswa::create([
            'prodi_id' => $ti->id,
            'nim' => '2024002',
            'nama' => 'Sari',
            'ipk' => 3.90,
        ]);
        
        \App\Models\Mahasiswa::create([
            'prodi_id' => $ti->id,
            'nim' => '2024003',
            'nama' => 'Lucky',
            'ipk' => 3.90,
        ]);
        
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
