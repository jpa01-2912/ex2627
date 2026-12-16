<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'role_id' => 1, 'first_name' => 'admin', 'last_name' => 'admin', 'dni' => '00000000A',
            'email' => 'admin@fotballib.com', 'phone' => '971123456', 'password' => '12345678',
        ]);
        User::factory(100)->create();
    }
}
