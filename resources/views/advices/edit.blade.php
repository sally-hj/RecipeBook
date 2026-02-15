@extends('layouts.app')

@section('content')
    <h2>Edit Cooking Advice</h2>

    <form method="POST" action="{{ route('advices.update', $advice->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="{{ $advice->title }}" required>
        </div>

        <div class="form-group">
            <label for="content">Content:</label>
            <textarea id="content" name="content" required>{{ $advice->content }}</textarea>
        </div>

        <button type="submit" class="btn-primary">Update Advice</button>
    </form>
@endsection
