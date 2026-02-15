@extends('layouts.app')

@section('content')
    <div class="h22" style="color:white;"><h2>Edit Recommended Recipe</h2></div>

    <form method="POST" action="{{ route('recommended.update', $recommended->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="recipe_id">Recipe:</label>
            <select name="recipe_id" id="recipe_id" required>
                @foreach($recipes as $recipe)
                    <option value="{{ $recipe->id }}" @if($recipe->id == $recommended->recipe_id) selected @endif>{{ $recipe->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="reason">Reason:</label>
            <textarea id="reason" name="reason" required>{{ $recommended->reason }}</textarea>
        </div>

        <button type="submit" class="btn-primary">Update Recommendation</button>
    </form>
@endsection
