<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Administrateur',
            'email'     => 'josemario@vortex-itech.site',
            'password'  => Hash::make('Motdepasse123'),
            'role'      => UserRole::ADMIN,
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Khalissa',
            'email'     => 'khalissacyria@gmail.com',
            'password'  => Hash::make('Motdepasse123'),
            'role'      => UserRole::VENDEUR,
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Vendeur Sextoys Test',
            'email'     => 'vendeur-sextoys@vortex-itech.site',
            'password'  => Hash::make('Motdepasse123'),
            'role'      => UserRole::VENDEUR_SEXTOYS,
            'is_active' => true,
        ]);
    }
}
