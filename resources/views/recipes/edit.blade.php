@extends('layouts.app')

@section('content')
    <div class="edit-recipe-container">
        <h2>Edit Recipe</h2>

        <form method="POST" action="/recipes/{{ $recipe->id }}" class="edit-recipe-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Recipe Title</label>
                <input type="text" id="title" name="title" value="{{ $recipe->title }}" placeholder="Enter Recipe Title">
            </div>

            <div class="form-group">
                <label for="description">Short Description</label>
                <textarea id="description" name="description" placeholder="Enter a brief description">{{ $recipe->description }}</textarea>
            </div>

            <div class="form-group">
                <label for="ingredients">Ingredients</label>
                <textarea id="ingredients" name="ingredients" placeholder="List ingredients, separated by commas">{{ $recipe->ingredients }}</textarea>
            </div>

            <div class="form-group">
                <label for="instructions">Instructions</label>
                <textarea id="instructions" name="instructions" placeholder="Describe the steps">{{ $recipe->instructions }}</textarea>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if($recipe->category_id == $category->id) selected @endif>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
