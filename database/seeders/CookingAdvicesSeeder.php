<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CookingAdvicesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cooking_advices')->insert([
            [
                'title' => 'How to Keep Your Kitchen Organized',
                'content' => 'Keep your kitchen tidy by organizing ingredients by type. For example, store spices together and group similar items in clear jars.',
                'user_id' => 1, // Assuming the first user (chef) created this advice
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Knife Skills for Beginners',
                'content' => 'When using a knife, always use a stable cutting board. Hold the knife correctly and always cut away from your body to ensure safety.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Importance of Resting Meat',
                'content' => 'Rest your meat after cooking for at least 5-10 minutes before serving. This allows the juices to redistribute, making it juicier and more flavorful.',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
