@extends('layouts.app')

@section('content')
    <h2>Create Category</h2>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter category name">
        </div>

        <div class="form-group">
            <label for="image">Image Address:</label>
            <input type="text" id="image" name="image" placeholder="Enter image URL">
        </div>

        <button type="submit" class="btn-primary">Create</button>
    </form>
@endsection
