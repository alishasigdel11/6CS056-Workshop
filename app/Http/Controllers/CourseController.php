<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index()
{
    $user = auth()->user();

    if ($user->role === 'admin') {
        $courses = Course::all();
    } else {
        $courses = $user->courses;
    }

    return view('course.list', [
        'courses' => $courses,
    ]);
}

    public function search(Request $request)
{
    $user = auth()->user();
    $search = $request->input('search', '');

    if ($user->role === 'admin') {
        $query = Course::query();
    } else {
        $query = $user->courses();
    }

    $courses = $query
        ->where('name', 'like', '%' . $search . '%')
        ->get();

    return response()->json([
        'courses' => $courses,
    ]);
}

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
{
    $course = $request->user()
        ->courses()
        ->create($request->validated());

    return redirect()
        ->route('courses.index')
        ->with('success', "Course {$course->name} created successfully!");
}

    public function show(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.detail', [
        'course' => $course,
    ]);
}

   public function edit(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.edit', [
        'course' => $course,
    ]);
}

   public function update(UpdateCourseRequest $request, Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->update($request->validated());

    return redirect()
        ->route('courses.show', $course->id)
        ->with('success', 'Course updated successfully!');
}

   public function destroy(Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course deleted successfully!');
}
}