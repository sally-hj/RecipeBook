@extends('layouts.app')

@section('content')
    <div class="advices-container">
        <h2>Cooking Advices</h2>

       @auth
            <a href="{{ route('advices.create') }}" class="btn-primary">Add Advice</a>
        @endauth

        @foreach ($advices as $advice)
            <div class="advice-item">
                <h3>{{ $advice->title }}</h3>
                <p>{{ $advice->content }}</p>

                @if (auth()->user() && auth()->user()->role === 'chef')
                    <a href="{{ route('advices.edit', $advice->id) }}" class="btn-primary">Edit</a>

                    <form method="POST" action="{{ route('advices.destroy', $advice->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endsection
