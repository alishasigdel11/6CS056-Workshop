@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Student Details</h1>
        <p class="mt-1 text-sm text-gray-600">
            View the complete information for this student.
        </p>
    </div>

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $student->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Student ID: {{ $student->id }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->id }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->name }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-1 font-semibold text-gray-900 break-all">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->phone ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->address ?: 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->age ?? 'N/A' }}
                </p>
            </div>

        </div>

        <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
            <a
                href="{{ route('students.edit', $student->id) }}"
                class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700"
            >
                Edit Student
            </a>

            <a
                href="{{ route('students.index') }}"
                class="rounded-md bg-gray-200 px-5 py-2.5 text-center font-medium text-gray-800 hover:bg-gray-300"
            >
                Back to Students
            </a>
        </div>

    </div>

@endsection
