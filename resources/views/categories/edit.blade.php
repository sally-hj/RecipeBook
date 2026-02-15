@extends('layouts.app')

@section('content')
    <h2>Edit Category</h2>

    <form method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" value="{{ $category->name }}">
        </div>

        <div class="form-group">
            <label for="image">Image Address:</label>
            <input type="text" id="image" name="image" value="{{ $category->image }}">
        </div>

        <button type="submit" class="btn-primary">Update</button>
    </form>
@endsection
