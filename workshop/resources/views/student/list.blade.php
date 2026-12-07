    @extends('layouts.app')

    @section('title', 'Students')

    @section('content')

        <h1>Student Management</h1>

        <x-alert type="success">
            {{ session('success') }}
        </x-alert>

        <div class="card">

            <a href="{{ route('students.create') }}" class="btn btn-primary">
                Add New Student
            </a>

            <h2>Student List</h2>

            <div class="form-group">
                <label for="student-search">Search Students</label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email or phone..."
                >
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date of Birth</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    <tr>
                        <td colspan="7">Loading students...</td>
                    </tr>
                </tbody>
            </table>

            <div class="pagination-controls">
                <button type="button" id="student-previous" class="btn">
                    Previous
                </button>

                <span id="student-page">Page 1 of 1</span>

                <button type="button" id="student-next" class="btn">
                    Next
                </button>
            </div>

        </div>

        <script>
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentSearchTimeout;
            let studentController = null;

            const studentSearch = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const studentPage = document.querySelector('#student-page');

            async function loadStudents(page = 1) {

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const params = new URLSearchParams({
                    search: studentSearch.value,
                    page: page
                });

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">Loading students...</td>
                    </tr>
                `;

                try {
                    const response = await fetch(
                        `{{ route('students.data') }}?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: studentController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load students.');
                    }

                    const data = await response.json();

                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;

                    if (data.students.length === 0) {
                        studentTableBody.innerHTML = `
                            <tr>
                                <td colspan="7">No students found.</td>
                            </tr>
                        `;
                    } else {
                        studentTableBody.innerHTML = data.students
                            .map(student => buildStudentRow(student))
                            .join('');
                    }

                    updateStudentPagination();

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Student loading error:', error);

                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="7">
                                Unable to load students. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }

            function escapeHTML(value) {
                return String(value ?? '').replace(
                    /[&<>"']/g,
                    char => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    })[char]
                );
            }

            function buildStudentRow(student) {

                const csrfToken = document.querySelector('meta[name="csrf-token"]')
                    ?.getAttribute('content') ?? '';

                return `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>${escapeHTML(student.date_of_birth)}</td>
                        <td>${escapeHTML(student.age)}</td>
                        <td>
                            <a href="/students/${student.id}"
                            class="btn btn-success">View</a>

                            <a href="/students/${student.id}/edit"
                            class="btn btn-primary">Edit</a>

                            <form action="/students/${student.id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }

            function updateStudentPagination() {

                studentPage.textContent =
                    `Page ${currentStudentPage} of ${lastStudentPage}`;

                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;
            }

            studentSearch.addEventListener('input', function () {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => {
                    loadStudents(1);
                }, 300);
            });

            previousButton.addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            nextButton.addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            loadStudents();
        </script>

    @endsection
