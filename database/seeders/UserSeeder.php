<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleId = DB::table('roles')->where('role_name', 'Administrator')->value('id');
        DB::table('users')->insert([
            'first_name' => 'Main',
            'last_name' => 'Administrator',
            'email' => 'sprdmnpals@gmail.com', 
            'password' => Hash::make('super_admin'),
            'is_active' => true,
            'role_id' => $roleId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
