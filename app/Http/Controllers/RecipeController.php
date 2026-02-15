<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    // List all recipes
    public function index()
    {
        $recipes = Recipe::with('category', 'user')->get();
        return response()->json($recipes);
    }

    // Show a single recipe
    public function show(Recipe $recipe)
    {
        $recipe->load('category', 'user');
        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }
    // Create a new recipe
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            // 'user_id' => 'required|exists:users,id',
        ]);

        try {
            Recipe::create([
                'title' => $request->title,
                'description' => $request->description,
                'ingredients' => $request->ingredients,
                'instructions' => $request->instructions,
                'category_id' => $request->category_id,
                'user_id' => Auth::id(), // Use the current user's ID
            ]);

            $categories = Category::all();
            return view('recipes.create', compact('categories'));
        } catch (\Exception $e) {
            Log::error('Failed to create recipe: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create recipe. Please try again.');
        }
    }

    // Update a recipe
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'ingredients' => 'sometimes|string',
            'instructions' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        $recipe->update($validated);
        $category = Category::find($recipe->category_id);
        return view('categories.show', compact('category'));
    }
    public function edit(Recipe $recipe)
    {
        $categories = Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }
    // Delete a recipe
    public function destroy(Recipe $recipe)
    {
        $category = Category::find($recipe->category_id);
        $recipe->delete();
        return view('categories.show', compact('category'));
    }
}
