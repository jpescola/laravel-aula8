<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 100; $i++) {
            Member::create([
                'firstname' => fake()->firstName(),
                'lastname' => fake()->lastName(),
                'plan_id' => rand(1, 3),
            ]);
        }
    }
}
