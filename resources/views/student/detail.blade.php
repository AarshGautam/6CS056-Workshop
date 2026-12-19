@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p> 
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}</p>
    <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>

    <a href="{{ route('students.edit', $student) }}" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">Edit Student</a>
    <a href="{{ route('students.index') }}" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition">Back to Students</a>
@endsection
