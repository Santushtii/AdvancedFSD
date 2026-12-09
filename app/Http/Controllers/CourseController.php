<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        // Admin can see all courses.
        // Regular users can only see their own courses.
        $courses = $request->user()->role === 'admin'
            ? Course::all()
            : $request->user()->courses;

        return view('course.list', ['courses' => $courses]);
    }

    // Show create form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Automatically assign the logged-in user's ID.
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display a particular course
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    // Show edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
    public function search(Request $request)
    {
        // Get the search term from the request.
        $search = $request->input('search', '');

        // Get the currently logged-in user.
        $user = $request->user();

        // Admin can search all courses.
        // Regular users can search only their own courses.
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Search for courses whose names contain the search term.
        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        // Return matching courses as JSON.
        return response()->json($courses);
    }

    // Validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
