<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'budi',
            'email' => 'admin@gmail.com',
            'password' => 12345678,
        ]);
        User::Factory(5)->create();
    }
}
