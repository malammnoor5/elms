<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Murtala Nuru',
            'email' => 'murtalanuru@gmail.com',
            'password' =>bcrypt('Malam5@#'),
            'roles' => 'admin',
            'status' => 'active'
        ]);
    }
}
