<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use Faker\Factory as Faker;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('it_IT');
        
        // Genera giochi casuali con Faker nella tabella categories
        for ($i = 0; $i < 15; $i++) {
            
            DB::table('categories')->insert([
                'name' => $faker->words(2, true) . ' Game',
                'description' => $faker->sentence(10),
                'min_age' => $faker->numberBetween(6, 18),
                'complexity_level' => $faker->randomElement(['Facile', 'Medio', 'Difficile']),
                'game_type' => $faker->randomElement(['Strategia', 'Fortuna', 'Misto']),
                'requires_cards' => $faker->boolean(),
                'requires_dice' => $faker->boolean(),
                'requires_board' => $faker->boolean(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
