<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
       
        DB::table('categories')->insert([
            ['name' => 'Pizza', 'image' => 'images/categories/pizza.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Desserts', 'image' => 'images/categories/desserts.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Salades', 'image' => 'images/categories/salad.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Soupe', 'image' => 'images/categories/soupe.jpg', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Traditional', 'image' => 'images/categories/traditional.jpg', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
