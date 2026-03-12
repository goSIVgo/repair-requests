<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Диспетчер — создаст, только если нет такого email
        User::firstOrCreate(
            ['email' => 'dispatcher@example.com'],
            [
                'name' => 'Иванов Иван',
                'password' => Hash::make('password'),
                'role' => 'dispatcher',
            ]
        );

        // Мастер 1
        User::firstOrCreate(
            ['email' => 'petrov@example.com'],
            [
                'name' => 'Петров Пётр',
                'password' => Hash::make('password'),
                'role' => 'worker',
            ]
        );

        // Мастер 2
        User::firstOrCreate(
            ['email' => 'sidorov@example.com'],
            [
                'name' => 'Сидоров Сидор',
                'password' => Hash::make('password'),
                'role' => 'worker',
            ]
        );
    }
}