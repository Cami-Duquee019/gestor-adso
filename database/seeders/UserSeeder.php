<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.seeder_password');

        if (!\is_string($password) || $password === '') {
            throw new RuntimeException('Set GESTOR_SEEDER_PASSWORD before running the user seeder.');
        }

        $users = [
            ['name' => 'Administrador ADSO', 'email' => 'admin@gestor.test', 'role' => 'admin'],
            ['name' => 'Instructor ADSO', 'email' => 'instructor@gestor.test', 'role' => 'instructor'],
            ['name' => 'Aprendiz ADSO', 'email' => 'aprendiz@gestor.test', 'role' => 'aprendiz'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($password),
                    'role' => $data['role'],
                ]
            );
        }
    }
}
