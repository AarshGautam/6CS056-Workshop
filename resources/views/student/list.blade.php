@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <div>
        <a href="{{ route('students.create') }}" class="btn">Add Student</a>
        <input type="text" id="student-search" placeholder="Search students...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <tr>
                <td colspan="4">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="pagination-controls" style="margin-top: 1rem;"></div>

    <script>
        const searchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const paginationControls = document.querySelector('#pagination-controls');

        let currentSearch = '';
        let currentController = null;

        function buildTableRow(student) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email ?? ''}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        function renderPagination(paginatedData) {
            paginationControls.innerHTML = '';

            if (paginatedData.last_page <= 1) {
                return;
            }

            const prevBtn = document.createElement('button');
            prevBtn.textContent = 'Previous';
            prevBtn.className = 'btn';
            prevBtn.disabled = !paginatedData.prev_page_url;
            prevBtn.addEventListener('click', () => fetchStudents(paginatedData.current_page - 1, currentSearch));

            const pageInfo = document.createElement('span');
            pageInfo.textContent = ` Page ${paginatedData.current_page} of ${paginatedData.last_page} `;
            pageInfo.style.margin = '0 10px';

            const nextBtn = document.createElement('button');
            nextBtn.textContent = 'Next';
            nextBtn.className = 'btn';
            nextBtn.disabled = !paginatedData.next_page_url;
            nextBtn.addEventListener('click', () => fetchStudents(paginatedData.current_page + 1, currentSearch));

            paginationControls.appendChild(prevBtn);
            paginationControls.appendChild(pageInfo);
            paginationControls.appendChild(nextBtn);
        }

        async function fetchStudents(page = 1, search = '') {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();

            try {
                const params = new URLSearchParams({
                    page: page,
                    search: search
                });

                const response = await fetch(`/students/data?${params.toString()}`, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: currentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                // Laravel's paginate() puts rows inside paginatedData.data
                const paginatedData = await response.json();
                const students = paginatedData.data;

                studentResults.innerHTML = '';

                if (students.length === 0) {
                    studentResults.innerHTML = '<tr><td colspan="4">No students found.</td></tr>';
                    paginationControls.innerHTML = '';
                    return;
                }

                students.forEach(student => {
                    studentResults.insertAdjacentHTML('beforeend', buildTableRow(student));
                });

                renderPagination(paginatedData);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to load students:', error);
                studentResults.innerHTML = '<tr><td colspan="4">Failed to load students. Please try again.</td></tr>';
            }
        }

        let searchTimeout;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            currentSearch = this.value;

            searchTimeout = setTimeout(() => {
                fetchStudents(1, currentSearch);
            }, 300);
        });

        // Automatically fetch page 1 when the page finishes loading
        document.addEventListener('DOMContentLoaded', () => {
            fetchStudents(1);
        });
    </script>
@endsection
