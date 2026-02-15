<?php
namespace App\Http\Controllers;

use App\Models\RecommendedByChef;
use App\Models\Recipe;
use Illuminate\Http\Request;

class RecommendedByChefController extends Controller
{
    public function index()
    {
        // Get all recommended recipes along with their details
        $recommendedRecipes = RecommendedByChef::with('recipe')->get();
        return view('recommended.index', compact('recommendedRecipes'));
    }

    public function create()
    {
        $recipes = Recipe::all(); // Get all recipes to choose from
        return view('recommended.create', compact('recipes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id',
            'reason' => 'required|string|max:255',
        ]);

        RecommendedByChef::create($request->all());
        return redirect()->route('recommended.index')->with('success', 'Recommendation added successfully!');
    }

    public function edit($id)
    {
        $recommended = RecommendedByChef::findOrFail($id);
        $recipes = Recipe::all(); // Get all recipes to choose from
        return view('recommended.edit', compact('recommended', 'recipes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id',
            'reason' => 'required|string|max:255',
        ]);

        $recommended = RecommendedByChef::findOrFail($id);
        $recommended->update($request->only(['recipe_id', 'reason']));
        return redirect()->route('recommended.index')->with('success', 'Recommendation updated successfully!');
    }

    public function destroy($id)
    {
        $recommended = RecommendedByChef::findOrFail($id);
        $recommended->delete();
        return redirect()->route('recommended.index')->with('success', 'Recommendation deleted successfully!');
    }
}
