<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    public function run()
    {
        // Pizza Recipes
        DB::table('recipes')->insert([
            [
                'title' => 'Pizza Margarita',
                'description' => 'A classic pizza with fresh mozzarella, tomato sauce, and basil.',
                'ingredients' => 'Dough, Tomato sauce, Mozzarella, Basil, Olive oil',
                'image' => 'images/recipes/margherita.jpg',
                'instructions' => '1. Preheat oven to 220°C. 2. Spread tomato sauce on dough. 3. Add mozzarella and basil. 4. Bake for 15 minutes.',
                'category_id' => 1, // Pizza category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pizza Poulet',
                'description' => 'Pizza topped with grilled chicken, tomatoes, and mozzarella.',
                'image' => 'images/recipes/pizzapoulet.jpg',
                'ingredients' => 'Dough, Tomato sauce, Grilled chicken, Mozzarella, Tomatoes, Olive oil',
                'instructions' => '1. Preheat oven to 220°C. 2. Spread tomato sauce. 3. Add grilled chicken and tomatoes. 4. Bake for 15 minutes.',
                'category_id' => 1, // Pizza category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Desserts Recipes
        DB::table('recipes')->insert([
            [
                'title' => 'Chocolate Cake',
                'description' => 'A rich and moist chocolate cake with a smooth chocolate frosting.',
                'image' => 'images/recipes/chocolate.jpg',
                'ingredients' => 'Flour, Cocoa powder, Eggs, Sugar, Butter, Milk, Vanilla extract, Chocolate',
                'instructions' => '1. Preheat oven to 180°C. 2. Mix dry ingredients. 3. Add wet ingredients. 4. Bake for 30 minutes.',
                'category_id' => 2, // Desserts category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Apple Pie',
                'description' => 'A delicious homemade apple pie with a buttery crust.',
                'image' => 'images/recipes/ApplePie.jpg',
                'ingredients' => 'Apples, Sugar, Cinnamon, Butter, Flour, Salt, Lemon juice',
                'instructions' => '1. Preheat oven to 200°C. 2. Prepare apples with sugar and spices. 3. Roll out dough. 4. Bake for 45 minutes.',
                'category_id' => 2, // Desserts category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Salades Recipes
        DB::table('recipes')->insert([
            [
                'title' => 'Caesar Salad',
                'description' => 'A fresh Caesar salad with lettuce, croutons, parmesan, and Caesar dressing.',
                'image' => 'images/recipes/caesar.jpg',
                'ingredients' => 'Lettuce, Croutons, Parmesan, Caesar dressing',
                'instructions' => '1. Toss lettuce with croutons and parmesan. 2. Add Caesar dressing and toss again.',
                'category_id' => 3, // Salades category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Greek Salad',
                'description' => 'A refreshing Greek salad with cucumbers, olives, feta, and tomatoes.',
                'image' => 'images/recipes/greek.jpg',
                'ingredients' => 'Cucumbers, Olives, Feta, Tomatoes, Red onion, Olive oil, Lemon',
                'instructions' => '1. Chop vegetables. 2. Toss with olives and feta. 3. Drizzle with olive oil and lemon.',
                'category_id' => 3, // Salades category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Soupe Recipes
        DB::table('recipes')->insert([
            [
                'title' => 'Tomato Soup',
                'description' => 'A smooth and flavorful tomato soup perfect for cold days.',
                'image' => 'images/recipes/tomate.jpg',
                'ingredients' => 'Tomatoes, Onion, Garlic, Olive oil, Salt, Pepper, Cream',
                'instructions' => '1. Sauté onion and garlic. 2. Add tomatoes and cook. 3. Blend and add cream.',
                'category_id' => 4, // Soupe category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Chicken Soup',
                'description' => 'A comforting chicken soup with vegetables and a flavorful broth.',
                'image' => 'images/recipes/chickensoup.jpg',
                'ingredients' => 'Chicken, Carrots, Celery, Onion, Garlic, Salt, Pepper',
                'instructions' => '1. Boil chicken and vegetables. 2. Add seasoning. 3. Simmer for 30 minutes.',
                'category_id' => 4, // Soupe category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Traditional Recipes
        DB::table('recipes')->insert([
            [
                'title' => 'Beef Stew',
                'description' => 'A hearty beef stew with tender beef and vegetables.',
                'image' => 'images/recipes/beef.jpg',
                'ingredients' => 'Beef, Carrots, Potatoes, Onion, Garlic, Beef broth',
                'instructions' => '1. Brown beef. 2. Add vegetables and broth. 3. Simmer for 1 hour.',
                'category_id' => 5, // Traditional category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Roast Chicken',
                'description' => 'A classic roast chicken with a crispy skin and juicy meat.',
                'image' => 'images/recipes/Roastchicken.jpg',
                'ingredients' => 'Chicken, Olive oil, Rosemary, Lemon, Garlic, Salt, Pepper',
                'instructions' => '1. Preheat oven to 180°C. 2. Season chicken. 3. Roast for 1 hour.',
                'category_id' => 5, // Traditional category
                'user_id' => 1,     // Assumes user with ID = 1 exists
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
