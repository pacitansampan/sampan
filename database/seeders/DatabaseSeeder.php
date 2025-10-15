<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $faker = Faker::create();

        // foreach (range(1, 5) as $index) { // 5 orang
        //     DB::table('users')->insert([
        //         'uid' => $faker->unique()->numerify('082025#########'),
        //         'status' => $faker->randomElement(['active', 'inactive']),
        //         'name' => $faker->name,
        //         'alias' => $faker->userName,
        //         'avatar' => "https://ui-avatars.com/api/?name=" . urlencode($faker->name),
        //         'email' => $faker->unique()->safeEmail,
        //         'email_verified_at' => $faker->optional()->dateTime(),
        //         'password' => Hash::make('password'), // default password
        //         'remember_token' => Str::random(10),
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //         'skill' => $faker->randomElement(['Laravel', 'PHP', 'React', 'IoT', 'AI']),
        //         'group' => $faker->randomElement(['admin', 'user', 'editor']),
        //         'address' => $faker->address,
        //         'phone' => $faker->phoneNumber,
        //         'instagram' => 'https://instagram.com/' . $faker->userName,
        //         'tiktok' => 'https://tiktok.com/@' . $faker->userName,
        //         'youtube' => 'https://youtube.com/' . $faker->userName,
        //         'facebook' => 'https://facebook.com/' . $faker->userName,
        //     ]);
        // }
        $this->call(RoleAndAdminSeeder::class);
    }
}
