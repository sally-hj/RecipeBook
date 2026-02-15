<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\RecommendedByChef;
use App\Models\Recipe;

class RecommendedByChefSeeder extends Seeder


{
    public function run()
    {
        DB::table('recommended_by_chef')->insert([
        [
            'recipe_id' => 13, // Replace with an actual recipe ID
            'reason' => 'Easy to cook and delicious!',
        ],

        [
            'recipe_id' => 17, // Replace with an actual recipe ID
            'reason' => 'Perfect for beginners.',
        ],
    ]);
    }
}
