<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\User;
use App\Role;
use Illuminate\Database\Seeder;

/**
 * Membuat lima akun anggota PKL Diskominfo Banyumas.
 * Hanya Afriza yang sudah memiliki email terdaftar; keempat anggota lain dikosongkan
 * sampai masing-masing melengkapi email melalui halaman Profil.
 */
class UserSeeder extends Seeder
{
    /**
     * @var list<array{username: string, name: string, email: string|null}>
     */
    private const ANGGOTA = [
        [
            'username' => 'afriza',
            'name' => "Afriza Nur 'Aini",
            'email' => 'afrizanuraini65@gmail.com',
        ],
        [
            'username' => 'ahmad',
            'name' => 'Ahmad Syihabullail Fakhrullah',
            'email' => null,
        ],
        [
            'username' => 'galang',
            'name' => "Galang Ma'aruf Sherinian",
            'email' => null,
        ],
        [
            'username' => 'kiara',
            'name' => 'Kiara Anindita',
            'email' => null,
        ],
        [
            'username' => 'mikail',
            'name' => 'Mikail Zabir Widodo',
            'email' => null,
        ],
    ];

    public function run(): void
    {
        $password = config('pkl.seed_password');
        $bidangId = Bidang::default()->id;

        foreach (self::ANGGOTA as $data) {
            User::firstOrCreate(['username' => $data['username']], [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $password,
                'role' => Role::Peserta,
                'is_active' => true,
                'bidang_id' => $bidangId,
            ]);
        }
    }
}
