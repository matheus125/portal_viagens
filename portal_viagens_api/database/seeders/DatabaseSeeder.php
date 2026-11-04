<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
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
        User::query()->updateOrCreate([
            'email' => 'admin@portalviagens.local',
        ], [
            'name' => 'Administrador',
            'login' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'Administrador',
            'status' => 'Ativo',
            'is_admin' => true,
        ]);
    }
}
