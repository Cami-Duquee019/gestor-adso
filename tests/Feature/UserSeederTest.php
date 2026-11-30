<?php

namespace Tests\Feature;

use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Config;
use RuntimeException;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    public function test_user_seeder_requires_an_explicit_password(): void
    {
        Config::set('app.seeder_password', null);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Set GESTOR_SEEDER_PASSWORD before running the user seeder.');

        app(UserSeeder::class)->run();
    }
}
