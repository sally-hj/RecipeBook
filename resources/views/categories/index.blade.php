@extends('layouts.app')

@section('content')
    <div class="categories-container">
        <h2>Categories</h2>

      
            <a href="{{ route('categories.create') }}" class="btn-primary">Add Category</a>
       

        @foreach($categories as $category)
            <div class="category-item">
                <a href="{{ route('categories.show', $category->id) }}">
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                    {{ $category->name }}
                </a>

                  
                    <button class="btn-primary" > <a href="{{ route('categories.edit', $category->id) }}" >Edit</a></button>

                    <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" >Delete</button>
                    </form>
               
            </div>
        @endforeach
    </div>
@endsection
