<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterIconsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('master_icons')->insert([
            [
                'id' => 1,
                'name' => 'home',
                'code' => 'ic-dashboard',
                'status' => 1, // Mengubah status menjadi 1
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 2,
                'name' => 'mail',
                'code' => 'ic-mail',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 3,
                'name' => 'file',
                'code' => 'ic-file',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 4,
                'name' => 'user',
                'code' => 'ic-user',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 5,
                'name' => 'api',
                'code' => 'ic-api',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 6,
                'name' => 'brief',
                'code' => 'ic-briefcase',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 7,
                'name' => 'db',
                'code' => 'ic-database',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 8,
                'name' => 'set',
                'code' => 'ic-settings',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 9,
                'name' => 'chat',
                'code' => 'ic-chat',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 10,
                'name' => 'ucard',
                'code' => 'ic-usercard',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 11,
                'name' => 'group',
                'code' => 'ic-group',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
            [
                'id' => 12,
                'name' => 'api2',
                'code' => 'ic-api2',
                'status' => 1,
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
            ],
        ]);
    }
}
