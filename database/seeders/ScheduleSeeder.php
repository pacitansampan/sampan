<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Schedule;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create();
        $daysInMonth = Carbon::now()->daysInMonth;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        for ($i = 0; $i < 50; $i++) { // misal 50 schedule
            $randomDay = rand(1, $daysInMonth);

            Schedule::create([
                'user_id' => rand(1, 200),
                'program_name' => $faker->sentence(3),
                'broadcast_date' => Carbon::create($currentYear, $currentMonth, $randomDay)->toDateString(),
            ]);
        }
    }
}
