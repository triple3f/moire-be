<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApiProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('api_product')->insert([
            // [
            //     'id' => 1,
            //     'lang' => 'id',
            //     'method' => 'GET',
            //     'name' => 'One Gate Payment',
            //     'description' => 'Sistem pembayaran terpadu yang memungkinkan pengguna melakukan transaksi dengan berbagai metode pembayaran melalui satu pintu atau platform, menyederhanakan proses pembayaran bagi merchant dan pengguna.',
            //     'url' => '',
            //     'slug' => 'one-gate-payment',
            //     'category_id' => 1,
            //     'status' => 1,
            //     'created_by_id' => 1,
            //     'updated_by_id' => NULL,
            //     'deleted_by_id' => NULL,
            //     'created_at' => Carbon::create('2024', '12', '14', '11', '50', '42'),
            //     'updated_at' => Carbon::create('2024', '12', '27', '11', '17', '48'),
            // ]
        ]);
    }
}
