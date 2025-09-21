<?php

namespace Database\Seeders;
use Faker\Factory as Factory;



use App\Models\Group;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //c1
    //   $group = new Group() ;
    //   $group->name = "NGo dình phuocsdcfsd ";
    //   $group->save();

      //c2: faker 
    //   $faker = Factory::create();
    //   $group = new Group() ;
    //   $group->name = $faker->name;
    //   $group->save();

    // c3: sài has_Users
    Group::factory()
        ->count(3) // số record cần tạo (ở đây là 2)
        ->sequence(
            ['name' => 'Ngô'],
            ['name' => 'Ahii'],
            ['name' => 'Phước']
        )
    ->hasUsers(5)
    ->create();
    }
}
