<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'integer'],
            'course_fee' => ['required', 'numeric'],
            'difficulty_level' => ['required', 'string', 'in:Beginner,Intermediate,Advanced'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Automatically attaches the logged-in user's ID
        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'integer'],
            'course_fee' => ['required', 'numeric'],
            'difficulty_level' => ['required', 'string', 'in:Beginner,Intermediate,Advanced'],
            'is_active' => ['required', 'boolean'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index');
    }

    public function search(Request $request)
    {
        // Extract the search parameter
        $search = $request->query('search');

        // Build the course query respecting role-based authorization:
        // Admin searches all courses; normal users search only their own courses
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        // Filter courses whose name contains the supplied search term
        if (!empty($search)) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        // Return the matching courses as JSON
        return response()->json($query->latest()->get());
    }
}
