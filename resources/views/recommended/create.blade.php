@extends('layouts.app')

@section('content')
   <div class="h2" style="color:white; "> <h2>Add Recommended Recipe</h2></div>

    <form method="POST" action="{{ route('recommended.store') }}">
        @csrf

        <div class="form-group">
            <label for="recipe_id">Recipe:</label>
            <select name="recipe_id" id="recipe_id" required>
                @foreach($recipes as $recipe)
                    <option value="{{ $recipe->id }}">{{ $recipe->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="reason">Reason:</label>
            <textarea id="reason" name="reason" placeholder="Enter recommendation reason" required></textarea>
        </div>

        <button type="submit" class="btn-primary">Add Recommendation</button>
    </form>
@endsection
