<?php

namespace Database\Seeders;

use App\Models\Deadline;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@test.com'], [
            'name' => 'Admin MKWK', 'role' => 'admin', 'password' => Hash::make('password'),
        ]);
        User::updateOrCreate(['email' => 'dosen@test.com'], [
            'name' => 'Dosen Uji', 'role' => 'dosen', 'password' => Hash::make('password'),
        ]);
        User::updateOrCreate(['email' => 'mhs@test.com'], [
            'name' => 'Mahasiswa Uji', 'role' => 'mahasiswa', 'password' => Hash::make('password'),
        ]);

        $dosenPassword = Hash::make('password123');
        $dosensMkwk = [
            [
                'name' => 'Abdullah Arif., S.Phil.,M.Phil',
                'email' => 'abdullah.arif.mkwk@test.com',
            ],
            [
                'name' => 'Dra. Aniek Irawatie., M.Si',
                'email' => 'aniek.irawatie.mkwk@test.com',
            ],
            [
                'name' => 'Handina Sulastrina Bakhtiar, SH. MH',
                'email' => 'handina.bakhtiar.mkwk@test.com',
            ],
            [
                'name' => 'Suprima, S.Pd.I., M.Pd.I',
                'email' => 'suprima.mkwk@test.com',
            ],
            [
                'name' => 'Ns. Eny Dewi Pamungkas, S.Kep., M.Kep.,',
                'email' => 'eny.pamungkas.mkwk@test.com',
            ],
            [
                'name' => 'Cristoporus Esandra Murta Kurniawan, SM, MM',
                'email' => 'cristoporus.kurniawan.mkwk@test.com',
            ],
        ];

        foreach ($dosensMkwk as $dosen) {
            User::updateOrCreate(
                ['email' => $dosen['email']],
                [
                    'name' => $dosen['name'],
                    'role' => 'dosen',
                    'password' => $dosenPassword,
                ]
            );
        }
        
        Deadline::updateOrCreate(
            ['title' => 'Pengumpulan Proposal PJBL'],
            ['type' => 'proposal', 'due_at' => now()->addDays(10)]
        );

        $this->call([
            RegistrationSeeder::class,
            Fitur2Seeder::class,
            Fitur4Seeder::class,
            PengajuanIzinSeeder::class,
        ]);
            // anggota lain menambahkan seeder fiturnya sendiri di sini
        
    }
    
}