<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate([
            'name' => 'Administrator',
            'password' => \bcrypt('1'),
            'role' => 'admin',
            'nohp' => '08123456789',
            'nohp_verified_at' => now(),
            'email' => 'admin1@gmail.com',
            'email_verified_at' => now(),
        ]);

        $user->assignRole('admin');

        $walimurid = User::updateOrCreate([
            'name' => 'Wali Murid',
            'email' => 'walimurid@gmail.com',
            'password' => \bcrypt('walimurid'),
            'nohp' => '08123456789',
            'nohp_verified_at' => now(),
            'email_verified_at' => now(),
            'role' => 'walimurid',
        ]);

        $walimurid->assignRole('walimurid');


        // User::insert($user);
    }
}
