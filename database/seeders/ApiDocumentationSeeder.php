<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApiDocumentationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('api_documentation')->insert([
        //     [
        //         'id' => 31,
        //         'is_parent' => 'no',
        //         'id_parent' => '',
        //         'title' => 'Libre Office',
        //         'sort' => 5,
        //         'path' => 'libre-office',
        //         'product_slug' => 'one-gate-payment',
        //         'lang' => 'id',
        //         'documentation' => "## Dokumentasi API: **User Management API**\n\n## Daftar Isi\n1. [Deskripsi API](#1-deskripsi-api)\n2. [Endpoint: Create User](#2-endpoint-create-user)\n\n---\n\n## 1. **Deskripsi API**\nUser Management API menyediakan endpoint untuk mengelola pengguna dalam sistem, seperti menambahkan pengguna baru, memperbarui informasi pengguna, mengambil data pengguna berdasarkan ID, serta menghapus pengguna.\n\n---\n\n## 2. **Endpoint: Create User**\n\n- **URL**: `/api/users`\n- **Method**: `POST`\n- **Description**: Menambahkan pengguna baru ke dalam sistem.\n\n### Request Body\n\n| Parameter      | Tipe Data | Keterangan                          | Contoh          |\n|----------------|-----------|--------------------------------------|-----------------|\n| `first_name`   | string    | Nama depan pengguna                 | `John`          |\n| `last_name`    | string    | Nama belakang pengguna              | `Doe`           |\n| `role`         | string    | Peran pengguna (e.g. `admin`, `user`) | `user`          |\n| `birthdate`    | string    | Tanggal lahir pengguna (format: YYYY-MM-DD) | `1990-01-01`    |\n\n### Contoh Request\n\n```json\n{\n  \"first_name\": \"John\",\n  \"last_name\": \"Doe\",\n  \"email\": \"john.doe@example.com\",\n  \"password\": \"password123\",\n  \"role\": \"user\",\n  \"birthdate\": \"1990-01-01\"\n}\n```\n### Contoh Response\n\n```json\n{\n  \"status\": \"success\",\n  \"message\": \"User created successfully\",\n  \"user_id\": 12345,\n  \"created_at\": \"2024-12-26T08:30:00Z\"\n}\n```\n\n---\n\n> [!NOTE]\n> Useful information that users should know, even when skimming content.\n\n> [!TIP]\n> Helpful advice for doing things better or more easily.\n\n> [!IMPORTANT]\n> Key information users need to know to achieve their goal.\n\n> [!WARNING]\n> Urgent info that needs immediate user attention to avoid problems.\n\n> [!CAUTION]\n> Advises about risks or negative outcomes of certain actions.\n\n\n![Alt Text](https://v3.vitejs.dev/assets/v3-docs.2bb7b882.png)",
        //         'status' => 1,
        //         'created_by_id' => 1,
        //         'updated_by_id' => NULL,
        //         'deleted_by_id' => NULL,
        //         'created_at' => Carbon::create('2024', '12', '26', '15', '58', '02'),
        //         'updated_at' => Carbon::create('2024', '12', '26', '23', '02', '42'),
        //     ],
        // ]);
    }
}
