<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('companies')->insert([
            [
                'id' => 1,
                'selected_api' => '',
                'summary' => '',
                'website' => '',
                'address' => '',
                'account_number' => NULL,
                'name' => 'Bank Sahabat Sampoerna',
                'email' => 'bss@email.com',
                'phone' => '123123',
                'regulator' => '',
                'slug' => 'bss',
                'permission' => '',
                'history' => 'bss.jpeg',
                'status' => 1,  // Assuming 'on' is represented as 1 for active status
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'created_at' => Carbon::create('2024', '12', '14', '10', '18', '31'),
                'updated_at' => Carbon::create('2024', '12', '19', '09', '47', '00'),
            ],
            [
                'id' => 2,
                'selected_api' => '1, 8',
                'summary' => 'penggunaan product Open Banking',
                'website' => 'www.google.com',
                'address' => 'sudirman',
                'account_number' => '1004823749',
                'name' => 'Testing',
                'email' => 'hairulpramz@gmail.com',
                'phone' => '081219895492',
                'regulator' => 'BI',
                'slug' => '',
                'permission' => 'ASPI',
                'history' => 'AAAAAAAA',
                'status' => 1,  // Assuming 'on' is represented as 1 for active status
                'created_by_id' => NULL,
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'created_at' => Carbon::create('2025', '01', '01', '15', '10', '34'),
                'updated_at' => Carbon::create('2025', '01', '19', '21', '33', '39'),
            ]
        ]);
    }
}
