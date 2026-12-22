@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Student Management
            </h1>
            <p class="mt-1 text-gray-500">
                Manage and view all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
            + Add New Student
        </a>
    </div>

    <!-- Success Alert -->
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>

    <!-- Student Table Panel -->
    <div class="overflow-hidden rounded-xl border border-blue-100 bg-white shadow-md">

        <!-- Search Section -->
        <div class="border-b border-blue-100 bg-blue-50 px-6 py-5">
            <h2 class="text-xl font-bold text-gray-800">
                Student List
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Search students by their name, email or phone number.
            </p>

            <div class="mt-4">
                <label for="student-search"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email or phone..."
                    class="w-full rounded-lg border border-blue-200 bg-white px-4 py-3 text-gray-700 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-200 sm:max-w-md"
                >
            </div>
        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] divide-y divide-gray-200 text-left text-sm">

                <thead class="bg-blue-100">
                    <tr>
                        <th class="px-5 py-4 font-bold text-blue-800">ID</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Name</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Email</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Phone</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Date of Birth</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Age</th>
                        <th class="px-5 py-4 font-bold text-blue-800">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-100 text-gray-600">
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-blue-100 bg-gray-50 px-6 py-4">

            <span id="student-page" class="text-sm font-medium text-gray-600">
                Page 1 of 1
            </span>

            <div class="flex gap-3">
                <button
                    type="button"
                    id="student-previous"
                    class="rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                    Previous
                </button>

                <button
                    type="button"
                    id="student-next"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                    Next
                </button>
            </div>

        </div>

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

    // Load students using AJAX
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
                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                    Loading students...
                </td>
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
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                            No students found.
                        </td>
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
                    <td colspan="7" class="px-5 py-8 text-center text-red-500">
                        Unable to load students. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    // Escape HTML to prevent unsafe HTML injection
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

    // Generate student table rows
    function buildStudentRow(student) {

        const csrfToken = document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') ?? '';

        return `
            <tr class="transition hover:bg-blue-50">

                <td class="px-5 py-4">
                    ${escapeHTML(student.id)}
                </td>

                <td class="px-5 py-4 font-semibold text-gray-800">
                    ${escapeHTML(student.name)}
                </td>

                <td class="px-5 py-4">
                    ${escapeHTML(student.email)}
                </td>

                <td class="px-5 py-4">
                    ${escapeHTML(student.phone)}
                </td>

                <td class="px-5 py-4">
                    ${escapeHTML(student.date_of_birth)}
                </td>

                <td class="px-5 py-4">
                    ${escapeHTML(student.age)}
                </td>

                <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">

                        <a href="/students/${encodeURIComponent(student.id)}"
                           class="rounded-md bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                            View
                        </a>

                        <a href="/students/${encodeURIComponent(student.id)}/edit"
                           class="rounded-md bg-amber-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                            Edit
                        </a>

                        <form action="/students/${encodeURIComponent(student.id)}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="rounded-md bg-red-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-600 cursor-pointer">
                                Delete
                            </button>

                        </form>

                    </div>
                </td>

            </tr>
        `;
    }

    // Update pagination buttons
    function updateStudentPagination() {

        studentPage.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

        previousButton.disabled = currentStudentPage <= 1;
        nextButton.disabled = currentStudentPage >= lastStudentPage;
    }

    // Search students with debounce
    studentSearch.addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });

    // Previous page
    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Next page
    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Load students when page opens
    loadStudents();
</script>

@endsection
