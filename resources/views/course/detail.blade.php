@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-600">
            View the complete information for this course.
        </p>
    </div>

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $course->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Course ID: {{ $course->id }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->id }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 leading-relaxed text-gray-900">
                    {{ $course->description ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->duration }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->fee }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Active</p>
                <p class="mt-1">
                    @if($course->is_active)
                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                            Yes
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">
                            No
                        </span>
                    @endif
                </p>
            </div>

        </div>

        <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
            <a
                href="{{ route('courses.edit', $course->id) }}"
                class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700"
            >
                Edit Course
            </a>

            <a
                href="{{ route('courses.index') }}"
                class="rounded-md bg-gray-200 px-5 py-2.5 text-center font-medium text-gray-800 hover:bg-gray-300"
            >
                Back to Courses
            </a>
        </div>

    </div>

@endsection
