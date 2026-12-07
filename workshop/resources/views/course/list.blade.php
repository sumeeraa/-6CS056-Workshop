@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Course Management</h1>

    <x-alert type="success">
        {{ session('success') }}
    </x-alert>

    <div class="card">

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Add New Course
        </a>

        <h2>Course List</h2>

        <div class="form-group">
            <label for="course-search">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} days</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-success">View</a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-primary">Edit</a>

                            <x-delete-form :route="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <script>
        let searchTimeout;
        let courseController = null;

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            const escapeHTML = value => String(value ?? '').replace(
                /[&<>"']/g,
                char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]
            );

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)} days</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${Number(course.is_active) ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="/courses/${course.id}" class="btn btn-success">View</a>
                        <a href="/courses/${course.id}/edit" class="btn btn-primary">Edit</a>

                        <form action="/courses/${course.id}" method="POST"
                              class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            const search = this.value;

            searchTimeout = setTimeout(() => {
                searchCourses(search);
            }, 300);
        });
    </script>

@endsection
