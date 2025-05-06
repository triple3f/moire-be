<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterBannersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('master_banners')->insert([
            // [
            //     'id' => 1,
            //     'name' => 'Layanan One Stop Banking untuk Kemudahan Bisnis Anda!',
            //     'image' => 'T3TdykGafD1734593521.jpg',
            //     'description' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. In suscipit molestias amet dolor aspernatur reprehenderit esse necessitatibus sint fugiat voluptas assumenda sunt alias autem, laboriosam ex quibusdam magni sapiente eum illum dolorem quos! Nisi omnis doloribus voluptatum reprehenderit. Perferendis, delectus? Quo itaque officiis, quis sequi neque repellendus corporis dicta facilis.',
            //     'lang' => 'id',
            //     'path' => '/login',
            //     'status' => 1,
            //     'created_by_id' => 1,
            //     'updated_by_id' => NULL,
            //     'deleted_by_id' => NULL,
            //     'created_at' => Carbon::create('2024', '12', '13', '17', '55', '45'),
            //     'updated_at' => Carbon::create('2024', '12', '25', '07', '44', '32'),
            // ],
        ]);
    }
}
