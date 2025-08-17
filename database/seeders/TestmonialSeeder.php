<?php

namespace Database\Seeders;

use App\Models\Testmonial;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestmonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Testmonial::factory()->count(20)->create();
    }
}
