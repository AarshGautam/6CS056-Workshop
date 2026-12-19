@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Course</h1>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
        @csrf
        @include('course._form', ['course' => new \App\Models\Course(['is_active' => true])])

        <div>
            <button type="submit" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                Create Course
            </button>
            <a href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition">
                Cancel
            </a>
        </div>
    </form>
@endsection
