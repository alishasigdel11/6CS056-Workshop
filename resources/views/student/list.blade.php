@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">
                Manage student records and information.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

        <div class="mb-5">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
                Search Students
            </label>

            <input
                type="text"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="mb-4 flex items-center justify-between gap-3">
            <button
                id="previous-page"
                disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Previous
            </button>

            <span id="page-info" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button
                id="next-page"
                disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Next
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] border-collapse text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-results" class="divide-y divide-gray-200 text-gray-700">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

<script>
    let currentPage = 1;
    let lastPage = 1;
    let searchTimeout;
    let searchController;

    const searchInput = document.getElementById('student-search');
    const studentResults = document.getElementById('student-results');
    const previousButton = document.getElementById('previous-page');
    const nextButton = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');

    function loadStudents(page = 1, search = '') {
        if (searchController) {
            searchController.abort();
        }

        searchController = new AbortController();

        studentResults.innerHTML = `
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                    Loading students...
                </td>
            </tr>
        `;

        fetch(`{{ route('students.data') }}?page=${page}&search=${encodeURIComponent(search)}`, {
            signal: searchController.signal
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load students.');
            }

            return response.json();
        })
        .then(data => {
            currentPage = data.current_page;
            lastPage = data.last_page;

            studentResults.innerHTML = '';

            if (data.students.length === 0) {
                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            } else {
                data.students.forEach(student => {
                    studentResults.innerHTML += `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">${student.id}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                            <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                            <td class="px-4 py-3">${escapeHtml(student.phone ?? '')}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="/students/${student.id}"
                                       class="text-blue-600 hover:text-blue-800 hover:underline">
                                        View
                                    </a>

                                    <a href="/students/${student.id}/edit"
                                       class="text-green-600 hover:text-green-800 hover:underline">
                                        Edit
                                    </a>

                                    <form action="/students/${student.id}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this student?')">
                                        <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                                        <input type="hidden" name="_method" value="DELETE">

                                        <button type="submit"
                                                class="rounded-md bg-red-600 px-3 py-1.5 text-white hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
        })
        .catch(error => {
            if (error.name !== 'AbortError') {
                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">
                            Error loading students. Please try again.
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
            loadStudents(1, searchInput.value);
        }, 300);
    });

    previousButton.addEventListener('click', function () {
        if (currentPage > 1) {
            loadStudents(currentPage - 1, searchInput.value);
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) {
            loadStudents(currentPage + 1, searchInput.value);
        }
    });

    // Load the first page when the page opens.
    loadStudents();
</script>

@endsection
