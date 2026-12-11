<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@softmechsolutions.com')],
            [
                'name' => 'Softmech Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD')),
            ]
        );
    }
}
