<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;


use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,  // Harus pertama!
            AdminUserSeeder::class, // Buat admin user
            UserSeeder::class,      // Buat test users
            ProductSeeder::class,   // Buat produk
            CouponSeeder::class,    // Buat kupon
            ReviewSeeder::class,    // Buat 300 review
            OrderSeeder::class,     // Buat order
        ]);
    }
}

