@extends('layouts.app')

@section('content')
    <div class="recommended-container" style="color:black; margin-top:70px;">
        <div class="h222" style="color:white;margin-left:310px;"><h2>Recommended Recipes by Chef </h2></div>
        @if (auth()->user() && auth()->user()->role === 'chef')
        <a href="{{ route('recommended.create') }}" class="btn-primary" style="margin-left:90px;">Add Recommendation</a>
@endif
        @foreach ($recommendedRecipes as $recommendation)
            <div class="recommended-item" style="margin-left:90px;font-size:22px;">
                <h3>{{ $recommendation->recipe->title }}</h3>
                <p>{{ $recommendation->reason }}</p>

                @if (auth()->user() && auth()->user()->role === 'chef')
                    <a href="{{ route('recommended.edit', $recommendation->id) }}" class="btn-primary">Edit</a>

                    <form method="POST" action="{{ route('recommended.destroy', $recommendation->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
