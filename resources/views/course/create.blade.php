
@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Create Course</h1>
        <p class="mt-1 text-sm text-gray-600">
            Enter the course information to add a new course.
        </p>
    </div>

    <div class="mx-auto max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                    Course Name
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">
                    Duration
                </label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    min="1"
                    value="{{ old('duration') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                @error('duration')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">
                    Fee
                </label>
                <input
                    type="number"
                    id="fee"
                    name="fee"
                    step="0.01"
                    min="0"
                    value="{{ old('fee') }}"
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                @error('fee')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
                    Difficulty
                </label>
                <select
                    id="difficulty"
                    name="difficulty"
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                    <option value="">Select Difficulty</option>
                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
                @error('difficulty')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700">
                    Active
                </label>
                <select
                    id="is_active"
                    name="is_active"
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                >
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>No</option>
                </select>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700"
                >
                    Create Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md bg-gray-200 px-5 py-2.5 text-center font-medium text-gray-800 hover:bg-gray-300"
                >
                    Back to Courses
                </a>
            </div>

        </form>
    </div>

@endsection
