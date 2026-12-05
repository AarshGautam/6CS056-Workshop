@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <h1>Login Page</h1>
    <form method="POST" action="{{ route('login') }}" class="form-group">
        @csrf
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
@endsection
