@extends('layouts.app')

@section('content')
    <h2>Add Cooking Advice</h2>

    <form method="POST" action="{{ route('advices.store') }}">
        @csrf
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" placeholder="Enter title" required>
        </div>

        <div class="form-group">
            <label for="content">Content:</label>
            <textarea id="content" name="content" placeholder="Enter advice content" required></textarea>
        </div>

        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        <button type="submit" class="btn-primary">Add Advice</button>
    </form>
@endsection
