<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $courses = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        $courses = $courses->orderByDesc('created_at')->orderByDesc('id')->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $user = $request->user();
        $courses = $user->role === 'admin'
            ? Course::query()
            : $user->courses();
        $search = trim($validated['search'] ?? '');

        if ($search !== '') {
            $courses->where('name', 'like', "%{$search}%");
        }

        return response()->json([
            'courses' => $courses
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active']),
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validated());
        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();
        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
