
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Register</h1>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div>
            <label>Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
</div>
@endsection
