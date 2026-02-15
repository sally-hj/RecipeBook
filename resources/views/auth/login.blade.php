@extends('layouts.app')

@section('content')


    <div class="login-container">
        <h2>Login</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required />
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" required />
            </div>

            <button type="submit" class="login-btn">Login</button>

            @if ($errors->any())
                <div class="error-messages">
                    @foreach ($errors->all() as $error)
                        <p class="error">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </form>
    </div>

@endsection
