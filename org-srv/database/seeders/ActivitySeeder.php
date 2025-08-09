<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ar extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // корневые
            $food = Activity::firstOrCreate(['name' => 'Food', 'parent_id' => null]);
            $it = Activity::firstOrCreate(['name' => 'IT', 'parent_id' => null]);
            $transportation = Activity::firstOrCreate(['name' => 'Transportation', 'parent_id' => null]);

            // Food
            Activity::firstOrCreate(['name' => 'Restaurants', 'parent_id' => $food->id]);
            Activity::firstOrCreate(['name' => 'Groceries',   'parent_id' => $food->id]);

            // IT
            Activity::firstOrCreate(['name' => 'Hardware',    'parent_id' => $it->id]);
            Activity::firstOrCreate(['name' => 'Software',    'parent_id' => $it->id]);

            // Transportation
            $taxi = Activity::firstOrCreate(['name' => 'Taxi', 'parent_id' => $transportation->id]);
            Activity::firstOrCreate(['name' => 'Leasing',     'parent_id' => $transportation->id]);

            // Taxi -> подкатегории
            Activity::firstOrCreate(['name' => 'Economy',     'parent_id' => $taxi->id]);
            Activity::firstOrCreate(['name' => 'Business',    'parent_id' => $taxi->id]);
        });
    }
}
