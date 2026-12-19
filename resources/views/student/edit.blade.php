@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Student</h1>
    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
        @csrf
        @method ('PUT' )
        @include('student._form', ['student' => $student])
        <button type="submit" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">Update Student</button>
        <a href="{{ route('students.show', $student) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition">
            Cancel
        </a>
    </form>
@endsection