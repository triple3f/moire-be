<?php

namespace Database\Seeders;

use App\Models\ApiCategories;
use Illuminate\Database\Seeder;
use App\Models\ApiCategory;  // Pastikan model ApiCategory sudah ada

class ApiCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ApiCategories::insert([
            [
                'id' => 1,
                'lang' => 'id',
                'slug' => 'open-banking',
                'name' => 'Open Banking Id',
                'image' => 'f1kbgXnVgF1734236867.png',
                'description' => 'Layanan open banking mencakup API berbagai layanan perbankan yang sudah memenuhi standardisasi SNAP Bank Indonesia dan bekerja sama dengan mitra perusahaan, dimana mitra perusahaan melakukan integrasi sistem untuk mendapatkan akses layanan perbankan milik BSS, sehingga layanan perbankan dapat digunakan oleh calon mitra atau mitra perusahaan melalui aplikasi mitra perusahaan. API Open Banking sudah sesuai dengan Standar Nasional Open API (SNAP)',
                'status' => 1,
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'sort' => 3
            ],
            [
                'id' => 2,
                'lang' => 'id',
                'slug' => 'va-ft',
                'name' => 'Virtual Account Transfer In',
                'image' => 'p3VqKikoty1734236902.png',
                'description' => 'Layanan Virtual Account & Fund Transfer sudah memenuhi standardisasi SNAP Bank Indonesia untuk memfasilitasi calon mitra perusahaan dalam menerima pembayaran dari berbagai sumber dan melakukan transfer dana. API Cash Management sudah sesuai dengan Standar Nasional Open API (SNAP)',
                'status' => 1,
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'sort' => 1
            ],
            [
                'id' => 7,
                'lang' => 'id',
                'slug' => 'visa-co-brand',
                'name' => 'Co-Brand Debit Card',
                'image' => 'ferK8RSiS61734236923.png',
                'description' => 'Dengan memanfaatkan jaringan luas Visa, anda dapat menawarkan beragam keuntungan kepada pelanggan, memperluas pangsa pasar, dan meningkatkan loyalitas konsumen',
                'status' => 1,
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'sort' => 5
            ],
            [
                'id' => 8,
                'lang' => 'id',
                'slug' => 'qris',
                'name' => 'QRIS MPM',
                'image' => 'yj9QFbWIHj1734593726.png',
                'description' => 'Layanan QRIS MPM adalah solusi pembayaran bagi calon mitra atau mitra perusahaan dengan memindai kode QR milik merchant yang memenuhi standardisasi Bank Indonesia. API QRIS MPM sudah sesuai dengan Standar Nasioanl Open API (SNAP)',
                'status' => 1,
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'sort' => 4
            ],
            [
                'id' => 13,
                'lang' => 'en',
                'slug' => 'open-banking',
                'name' => 'Open Banking En',
                'image' => 'f1kbgXnVgF1734236867.png',
                'description' => 'Open banking services include APIs for various banking services that comply with Bank Indonesia\'s SNAP standards and are in partnership with business partners. These partners integrate their systems to gain access to BSS banking services, enabling the services to be used by potential or existing partners through their applications. The Open Banking API adheres to the National Open API (SNAP) standards.',
                'status' => 1,
                'created_by_id' => '1',
                'updated_by_id' => NULL,
                'deleted_by_id' => NULL,
                'sort' => 3
            ],
            // Tambahkan data lainnya dengan cara yang sama...
        ]);
    }
}
