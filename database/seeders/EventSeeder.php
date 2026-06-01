<?php

namespace Database\Seeders;

use \App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // every event owned by a user and every user can have many events so we need to create some users first and then create some events for each user
        $users= User::all();
        for($i=0; $i<200 ; $i++)
        {
            $user=$users->random();
            \App\Models\Event::factory()->create([
                'user_id'=>$user->id,
                'name'=> fake()->unique()->sentence(3),
                'description'=>fake()->text,
                'start_time'=>fake()->dateTimeBetween('now','+1 month'),
                'end_time'=>fake()->dateTimeBetween('+1 month','+2 month'),
            ]);

        }
    }
}
