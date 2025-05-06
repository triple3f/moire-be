<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // DB::table('users')->truncate(); 
        $users = [
            [
                'name' => 'Superuser',
                'email' => 'superuser@example.com',
                'phone' => '123123123',
                'status' => 1,
                'level_id' => 1,
                'created_by_id' => 1,
                'password' => bcrypt("12345678")
            ],
        ];
        User::insert($users);
    }
    
}
