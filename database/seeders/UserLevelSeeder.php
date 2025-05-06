<?php

namespace Database\Seeders;

use App\Models\UserLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('user_levels')->truncate(); 
        $userlevels = [
            [
                'id' => 1,
                'name' => 'SuperUser',
                'status' => 1,  // Mengubah status menjadi 1
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 2,
                'name' => 'Guest',
                'status' => 1,  // Mengubah status menjadi 1
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
        ];
        UserLevel::insert($userlevels);
    }
}
