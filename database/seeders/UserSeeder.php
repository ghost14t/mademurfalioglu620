<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@pusulagezi.test'],
            [
                'name' => 'M. Adem Urfalıoğlu',
                'password' => Hash::make('password'),
                'role' => 'yönetici',
                'email_verified_at' => now(),
                'last_login_at' => now()->subHours(2),
                'last_login_device' => 'Windows / Chrome',
                'last_login_ip' => '127.0.0.1',
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@pusulagezi.test'],
            [
                'name' => 'Zeynep Karaca (Editör)',
                'password' => Hash::make('password'),
                'role' => 'editör',
                'email_verified_at' => now(),
                'last_login_at' => now()->subDay(),
                'last_login_device' => 'macOS / Safari',
                'last_login_ip' => '127.0.0.1',
            ]
        );

        User::updateOrCreate(
            ['email' => 'okur@pusulagezi.test'],
            [
                'name' => 'Kerem Yılmaz (Okur)',
                'password' => Hash::make('password'),
                'role' => 'kullanıcı',
                'email_verified_at' => now(),
                'last_login_at' => now()->subHours(5),
                'last_login_device' => 'Android / Chrome',
                'last_login_ip' => '127.0.0.1',
            ]
        );

        if (User::count() < 15) {
            User::factory()->count(2)->create(['role' => 'editör']);
            User::factory()->count(15)->create(['role' => 'kullanıcı']);
        }
    }
}
