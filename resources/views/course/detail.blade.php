@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
    <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format($course->course_fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty_level }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
    <a href="{{ route('courses.edit', $course) }}" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition">Back to Courses</a>
@endsection