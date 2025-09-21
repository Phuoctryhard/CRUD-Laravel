<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Group;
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

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // cách 1 

        // $this->call([
        //     GroupSeeder::class
        // ]);

        // C2: use factory 
        // Group::factory()
        //     ->count(1)   // tạo 50 Group
        //     ->create();
        // c3 : sequence factory 
    //     Group::factory()
    //     ->count(2) // số record cần tạo (ở đây là 2)
    //     ->sequence(
    //         ['name' => 'Ngô'],
    //         ['name' => 'Ahii']
    //     )
    // ->create();

    }
}
// php artisan migrate:fresh --seed
