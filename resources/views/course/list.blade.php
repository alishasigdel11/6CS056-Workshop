@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">Manage and search available courses.</p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
        Create Course
    </a>
</div>

<div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

    <div class="mb-5">
        <input
            type="text"
            id="course-search"
            placeholder="Search courses..."
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm text-gray-700">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Description</th>
                    <th class="px-4 py-3 font-semibold">Duration</th>
                    <th class="px-4 py-3 font-semibold">Fee</th>
                    <th class="px-4 py-3 font-semibold">Difficulty</th>
                    <th class="px-4 py-3 font-semibold">Active</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)

                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->description }}</td>
                        <td class="px-4 py-3">{{ $course->duration }}</td>
                        <td class="px-4 py-3">{{ $course->fee }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('courses.show', $course->id) }}"
                               class="text-blue-600 hover:underline">View</a>

                            <a href="{{ route('courses.edit', $course->id) }}"
                               class="ml-2 text-green-600 hover:underline">Edit</a>

                            <form action="{{ route('courses.destroy', $course->id) }}"
                                  method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="ml-2 rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>
</div>

<script>
    let searchTimeout;
    let searchController;

    const searchInput = document.getElementById('course-search');
    const courseResults = document.getElementById('course-results');

    function loadCourses(search = '') {
        if (searchController) {
            searchController.abort();
        }

        searchController = new AbortController();

        fetch(`{{ route('courses.search') }}?search=${encodeURIComponent(search)}`, {
            signal: searchController.signal
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load courses.');
            }

            return response.json();
        })
        .then(data => {
            courseResults.innerHTML = '';

            if (data.courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                `;
                return;
            }

            data.courses.forEach(course => {
                courseResults.innerHTML += `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">${course.id}</td>
                        <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(course.description ?? '')}</td>
                        <td class="px-4 py-3">${course.duration}</td>
                        <td class="px-4 py-3">${course.fee}</td>
                        <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                        <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="/courses/${course.id}" class="text-blue-600 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="ml-2 text-green-600 hover:underline">Edit</a>

                            <form action="/courses/${course.id}" method="POST" class="inline">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="ml-2 rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(error => {
            if (error.name !== 'AbortError') {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-red-600">
                            Error loading courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        });
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value;
        return element.innerHTML;
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            loadCourses(searchInput.value);
        }, 300);
    });
</script>

@endsection
