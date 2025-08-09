<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::updateOrCreate(['email' => 'user@gmail.com'], [
            'name' => 'user',
            'password' => bcrypt('12345678'),
        ]);
        // php artisan make:seeder UserSeeder
        // php artisan db:seed UserSeeder
    }
}
