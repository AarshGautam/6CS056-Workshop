@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <div>
        <a href="{{ route('students.create') }}" class="btn">Add Student</a>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email ?? ''}</td>
                        <td>${student.phone ?? ''}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector("#student-previous");
            const nextButton = document.querySelector("#student-next");
            const pageLabel = document.querySelector("#student-page");

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            // Abort the previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController.
            studentController = new AbortController();

            const tableBody = document.querySelector("#student-table-body");

            try {
                // Get the current search value.
                const search = document.querySelector("#student-search").value;

                // Build the URL containing search and page.
                const params = new URLSearchParams({
                    search: search,
                    page: page
                });
                const url = `/students/data?${params.toString()}`;

                // Send the Fetch request with AbortController signal.
                const response = await fetch(url, {
                    headers: {
                        "Accept": "application/json"
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                console.error("Error loading students:", error);
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        let studentSearchTimeout;
        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                // Cancel the previous timeout.
                clearTimeout(studentSearchTimeout);

                // Start a new timeout and load page 1 after the timeout.
                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });
    </script>
@endsection
