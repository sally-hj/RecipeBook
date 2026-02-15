@extends('layouts.app')

@section('content')
    <div class="create-recipe-container">
        <h2>Create Recipe</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('recipes.store') }}" class="create-recipe-form">
            @csrf

            <div class="f"  >
               <label for="title">Title:</label>
                <input type="text" id="title" name="title" placeholder="Enter recipe title">
            </div>

            <div class="f">
                <label for="description">Description:</label>
                <textarea id="description" name="description" placeholder="Enter a short description"></textarea>
            </div>

            <div class="f">
                <label for="ingredients">Ingredients:</label>
                <textarea id="ingredients" name="ingredients" placeholder="List ingredients, separated by commas"></textarea>
            </div>

            <div class="f">
                <label for="instructions">Instructions:</label>
                <textarea id="instructions" name="instructions" placeholder="Write the preparation steps"></textarea>
            </div>

            <div class="f">
                <label for="category_id">Category:</label>
                <select id="category_id" name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="f">
                <label for="image">Image Address:</label>
                <input type="text" id="image" name="image" placeholder="Enter image URL">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Create Recipe</button>
            </div>
        </form>
    </div>
@endsection
