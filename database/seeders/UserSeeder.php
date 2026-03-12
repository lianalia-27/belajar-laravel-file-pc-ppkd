<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //create, bulk(insert)
        User::create([
            'name' => 'Lia',
            'email' => 'lia@gmail.com',
            'password' => '12345678',
            'role_id' => 1,
        ]);
    }
}
