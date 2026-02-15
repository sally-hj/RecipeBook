@extends('layouts.app')

@section('content')
    <div class="R">
    <h2><strong>Category:</strong> {{ $recipe->category->name }}</h2>
    <p>{{ $recipe->title }}</p>
    <img src="{{ asset($recipe->image) }}" alt="{{ $recipe->title }}" class="pic2">
    <p><strong>Description:</strong> {{ $recipe->description }}</p>
    <p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
    <p><strong>Instructions:</strong> {{ $recipe->instructions }}</p>
    @if(auth()->user() && auth()->user()->isChef())
        <form method="POST" action="/recipes/{{ $recipe->id }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Recipe</button>
        </form>
    
    @endif
</div>
@endsection
