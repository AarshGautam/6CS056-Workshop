@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <h1>Register Page</h1>
    <form method="POST" action="{{ route('register') }}" class="form-group">
        @csrf

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="block w-full px-3.5 py-2.5 bg-white text-gray-900 text-sm rounded-md border {{ $errors->has('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }} focus:outline-none focus:ring-2 transition">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input type="password" name="password" required class="block w-full px-3.5 py-2.5 bg-white text-gray-900 text-sm rounded-md border {{ $errors->has('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }} focus:outline-none focus:ring-2 transition">
            @error('password') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="block w-full px-3.5 py-2.5 bg-white text-gray-900 text-sm rounded-md border {{ $errors->has('password_confirmation') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }} focus:outline-none focus:ring-2 transition">
            @error('password_confirmation') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
            Register</button>
    </form>
@endsection