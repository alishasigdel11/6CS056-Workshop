@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <br><br>

    <input
    type="text"
    id="course-search"
    placeholder="Search courses..."
>
    <br><br>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course->id) }}">
                            Edit
                        </a>

                        <form
                            action="{{ route('courses.destroy', $course->id) }}"
                            method="POST"
                            style="display:inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8">
                        No courses found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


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
                        <td colspan="8">No courses found.</td>
                    </tr>
                `;
                return;
            }

            data.courses.forEach(course => {
                courseResults.innerHTML += `
                    <tr>
                        <td>${course.id}</td>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.description ?? '')}</td>
                        <td>${course.duration}</td>
                        <td>${course.fee}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}" method="POST" style="display:inline">
                            <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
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
                        <td colspan="8">Error loading courses. Please try again.</td>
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