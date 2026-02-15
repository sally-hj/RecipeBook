@extends('layouts.app')

@section('content')
    <!-- Search bar with Add Category button -->
    <div class="search-bar">
        <form method="GET" action="/">
            <input type="text" name="search" placeholder="Search recipes...">
            <button type="submit">Search</button>
        </form>
        
        @auth
            <a href="{{ route('categories.create') }}" class="btn-primary" style="margin-left: -460px;">Add Category</a>
        @endauth
    </div>

    <!-- Categories -->
    <div class="C">
        <h2>Categories</h2>
    </div>
    <div class="categories">
        @foreach($categories as $category)
            <div class="category-item">
                <a href="/categories/{{ $category->id }}">
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                    <div>{{ $category->name }}</div>
                </a>

                @auth
                @if(auth()->user() && auth()->user()->isChef())
                    <div class="category-actions">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn-primary" >Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger"style=" margin-right:-60px;" >Delete</button>
                        </form>
                    </div>
                    @endif
                @endauth
            </div>
        @endforeach
    </div>
@endsection
