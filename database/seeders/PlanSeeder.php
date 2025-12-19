<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints(); // di disable terlebih dahulu foreign key nya agar tidak bentrok

        DB::table("plans")->truncate(); // mengkosongkan table nya terlebih dahulu

        $plans = [
            [
                'title' => 'Basic',
                'price' => 49999,
                'duration' => 30,
                'resolution' => '720p',
                'max_devices' => 1,
                'created_at' => now(),
                'updated_at'=> now(),
            ],
            [
                'title' => 'Standard',
                'price' => 89999,
                'duration' => 30,
                'resolution' => '1080p',
                'max_devices' => 2,
                'created_at' => now(),
                'updated_at'=> now(),
            ],
            [
                'title' => 'Premium',
                'price' => 129999,
                'duration' => 30,
                'resolution' => '4k',
                'max_devices' => 4,
                'created_at' => now(),
                'updated_at'=> now(),
            ]
        ];

        DB::table('plans')->insert($plans);

        Schema::enableForeignKeyConstraints();
    }
}
