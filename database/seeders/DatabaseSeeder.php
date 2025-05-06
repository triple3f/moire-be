<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Menjalankan seeder lain di sini, misalnya:
        $this->call([
            ApiCategoriesSeeder::class,
            ApiDocumentationSeeder::class,
            ApiProductSeeder::class,
            CompaniesSeeder::class,
            MasterBannersSeeder::class,
            MasterDepartmentSeeder::class,
            MasterFaqSeeder::class,
            MasterIconsSeeder::class,
            MasterParamsSeeder::class,
            TestimonSeeder::class,
            UserAccessSeeder::class,
            UserLevelSeeder::class,
            UserMenusSeeder::class,
            UserPermissionsSeeder::class,
            UsersSeeder::class,
            UserStaffSeeder::class,
            // tambahkan seeder lainnya di sini
        ]);
    }
}
