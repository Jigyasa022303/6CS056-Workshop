
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Login</h1>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div>
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>
</div>
@endsection
