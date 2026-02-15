@extends('layouts.app')

@section('content')
<div class="category-header">
    <h2>{{ $category->name }}</h2>

    @auth
          <button class="add-recipe-btn"> <a href="/recipes/create">Add Recipe</a> </button>
    @endauth
</div>
    <ul class="recipes-list">
        @foreach($category->recipes as $recipe)
            <li class="recipe-item">
                <h3>{{ $recipe->title }}</h3>
               <img src="{{ asset($recipe->image) }}" alt="{{ $recipe->title }}" class="pic"> 
                <p>{{ $recipe->description }}</p>
                <div class="recipe-actions">
                <button class="view-btn"><a href="/recipes/{{ $recipe->id }}">View Recipe</a></button>
                @if(auth()->user() && auth()->user()->isChef())
                <button class="edit-btn"> <a href="/recipes/{{ $recipe->id }}/edit">Edit Recipe</a></button>   
                    <form method="POST" action="/recipes/{{ $recipe->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="delete-btn" type="submit">Delete</button>
                    </form>
                @endif
</div>
            </li>
        @endforeach
    </ul>
@endsection
