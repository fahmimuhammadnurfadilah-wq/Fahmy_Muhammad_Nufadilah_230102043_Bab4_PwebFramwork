<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Membuat sample coupons...');

        $now = Carbon::now();

        for ($i = 0; $i < 40; $i++) {
            $expires = rand(0, 1)
                ? $now->copy()->addDays(rand(1, 180))
                : $now->copy()->subDays(rand(1, 180));

            $usage_limit = rand(1, 100);
            $used = rand(0, $usage_limit);

            DB::table('coupons')->insert([
                'code' => strtoupper(Str::random(8)),
                'discount_type' => rand(0, 1) ? 'percent' : 'fixed',
                'discount_value' => rand(5, 50),
                'min_order' => rand(0, 200000),
                'expires_at' => $expires,
                'usage_limit' => $usage_limit,
                'used_count' => $used,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ 40 coupons berhasil dibuat.');
    }
}
