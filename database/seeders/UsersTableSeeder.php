<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@tif.com',
            'password' => Hash::make('admintif'),
            'Role' => 'Admin',
        ]);

        DB::table('users')->insert([
            'name' => 'furqon',
            'email' => 'furqon@tif.com',
            'password' => Hash::make('tif12345'),
            'role' => 'user',
        ]);
    }
}
