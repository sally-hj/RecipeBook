@extends('layouts.app')

@section('content')
    <div class="register-container">
        <h2>Create Account</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" name="firstname" value="{{ old('firstname') }}" required />
            </div>

            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" name="lastname" value="{{ old('lastname') }}" required />
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required />
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" required />
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" name="password_confirmation" required />
            </div>

            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" required>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    <option value="chef" {{ old('role') == 'chef' ? 'selected' : '' }}>Chef</option>
                </select>
            </div>

            <button type="submit" class="register-btn">Register</button>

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
