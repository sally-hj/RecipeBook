<?php

namespace App\Http\Controllers;

use App\Models\CookingAdvice;
use Illuminate\Http\Request;

class CookingAdviceController extends Controller
{
    public function index()
    {
        $advices = CookingAdvice::all();
        return view('advices.index', compact('advices'));
    }

    public function create()
    {
        return view('advices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'user_id' => 'required|exists:users,id',
        ]);

        CookingAdvice::create($request->all());
        return redirect()->route('advices.index')->with('success', 'Advice added successfully!');
    }

    public function edit($id)
    {
        $advice = CookingAdvice::findOrFail($id);
        return view('advices.edit', compact('advice'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ]);

        $advice = CookingAdvice::findOrFail($id);
        $advice->update($request->only(['title', 'content']));
        return redirect()->route('advices.index')->with('success', 'Advice updated successfully!');
    }

    public function destroy($id)
    {
        $advice = CookingAdvice::findOrFail($id);
        $advice->delete();
        return redirect()->route('advices.index')->with('success', 'Advice deleted successfully!');
    }
}
