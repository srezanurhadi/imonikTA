<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        User::create([
            'name' => 'omahiot',
            'username' => 'omahiot123',
            'password' => bcrypt('123'),
            'email' => 'omahiot@gmail.com',
        ]);
    }
}
