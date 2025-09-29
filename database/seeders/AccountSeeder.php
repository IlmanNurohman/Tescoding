<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    public function run()
    {
        DB::table('account')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'name' => 'Admin User',
                'role' => 'admin'
            ],
            [
                'username' => 'author',
                'password' => Hash::make('author'),
                'name' => 'Author User',
                'role' => 'author'
            ],
        ]);
    }
}