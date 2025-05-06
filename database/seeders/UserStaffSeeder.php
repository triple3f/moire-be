<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserStaffSeeder extends Seeder
{
    public function run()
    {
        DB::table('user_staff')->insert([
            [
                'id' => 1,
                'code' => '001',
                'user_id' => 1,
                'company_id' => 1,
                'department_id' => 3,
                'status' => 1,  // Mengubah status menjadi 1
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ]
        ]);
    }
}
