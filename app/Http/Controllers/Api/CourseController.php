<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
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

    return CourseResource::collection($courses);
}

    public function store(StoreCourseRequest $request)
{
    $course = $request->user()
        ->courses()
        ->create($request->validated());

    return (new CourseResource($course))
        ->response()
        ->setStatusCode(201);
}

   public function show(Course $course)
{
    Gate::authorize('manage-course', $course);

    return new CourseResource($course);
}

    public function update(UpdateCourseRequest $request, Course $course)
{
    Gate::authorize('manage-course', $course);

    $course->update($request->validated());

    return new CourseResource($course->fresh());
}
   public function destroy(Course $course): JsonResponse
{
    Gate::authorize('manage-course', $course);

    $course->delete();

    return response()->json(null, 204);
}
}
