@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Students</h1>
    <a href="{{ route('students.create') }}" class="btn w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-blue-600 text-white text-sm font-medium cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">Create Student</a>
    <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
        <thead class="bg-gray-100 text-gray-700 font-semibold">
            <tr>
                <th class="px-4 py-3.5 whitespace-nowrap">ID</th>
                <th class="px-4 py-3.5 whitespace-nowrap">Name</th>
                <th class="px-4 py-3.5 whitespace-nowrap">Email</th>
                <th class="px-4 py-3.5 whitespace-nowrap">Phone</th>
                <th class="px-4 py-3.5 whitespace-nowrap">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($students as $student)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $student->id }}</td>
                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $student->name }}</td>   
                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $student->email }}</td>
                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $student->phone }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}">View</a>
                        <a href="{{ route('students.edit', $student) }}">Edit</a>
                        <x-delete-form :action="route('students.destroy', $student)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
