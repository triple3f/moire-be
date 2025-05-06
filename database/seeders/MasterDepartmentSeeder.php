<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('departments')->insert([
            [
                'id' => 3,
                'name' => 'IT',
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'created_at' => Carbon::create('2024', '12', '14', '10', '23', '51'),
                'updated_at' => Carbon::create('2024', '12', '14', '10', '23', '51'),
            ],
            [
                'id' => 4,
                'name' => 'Business',
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'created_at' => Carbon::create('2024', '12', '14', '10', '23', '51'),
                'updated_at' => Carbon::create('2024', '12', '14', '10', '23', '51'),
            ],
        ]);
    }
}
