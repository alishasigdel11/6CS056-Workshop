@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <br><br>

    <input
    type="text"
    id="student-search"
    placeholder="Search students..."
    >

    <br><br>

<button id="previous-page" disabled>Previous</button>
<span id="page-info">Page 1</span>
<button id="next-page" disabled>Next</button>

<br><br>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
    <tr>
        <td colspan="5">Loading students...</td>
    </tr>
    </tbody>

           

    </table>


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

        studentResults.innerHTML = '<tr><td colspan="5">Loading students...</td></tr>';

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
                studentResults.innerHTML =
                    '<tr><td colspan="5">No students found.</td></tr>';
            } else {
                data.students.forEach(student => {
                    studentResults.innerHTML += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone ?? '')}</td>
                            <td>
                                <a href="/students/${student.id}">View</a>
                                <a href="/students/${student.id}/edit">Edit</a>

                                 <form action="/students/${student.id}" method="POST" style="display:inline">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit">Delete</button>
                                </form>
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
                studentResults.innerHTML =
                    '<tr><td colspan="5">Error loading students. Please try again.</td></tr>';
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