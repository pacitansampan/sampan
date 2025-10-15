<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agenda;
use Carbon\Carbon;
use Faker\Factory as Faker;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Ambil bulan sekarang (misal Agustus)
        $startDate = Carbon::now()->startOfMonth(); 
        $endDate = (clone $startDate)->addMonths(2)->endOfMonth(); // 3 bulan (bulan ini + 2)

        // Loop tanggal dari startDate sampai endDate
        $period = new \DatePeriod(
            $startDate,
            new \DateInterval('P1D'),
            $endDate
        );

        foreach ($period as $date) {
            // Random berapa banyak agenda dalam 1 hari
            $agendaCount = rand(1, 3);

            for ($i = 0; $i < $agendaCount; $i++) {
                Agenda::create([
                    'user_id'    => 1, // sementara fix user_id 1, bisa kamu randomin juga
                    'title'      => $faker->sentence(3),
                    'description'=> $faker->paragraph,
                    'location'   => $faker->city,
                    'tanggal'    => $date->format('Y-m-d'),
                    'waktu_mulai'=> $faker->time('H:i'),
                    'waktu_selesai' => $faker->time('H:i'),
                ]);
            }
        }
    }
}
