@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Course Management</h1>
        <p class="mt-1 text-gray-500">Manage and view all available courses.</p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
        + Add New Course
    </a>
</div>

<x-alert type="success">
    {{ session('success') }}
</x-alert>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-md">

    <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">
        <h2 class="text-xl font-bold text-gray-800">Course List</h2>
        <p class="mt-1 text-sm text-gray-500">View and manage course information.</p>

        <div class="mt-4">
            <label for="course-search"
                   class="mb-2 block text-sm font-semibold text-gray-700">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-700 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 sm:max-w-md"
            >
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] divide-y divide-gray-200 text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">ID</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Course Name</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Duration</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Fee</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Difficulty</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Status</th>
                    <th class="px-5 py-4 text-sm font-bold text-gray-700">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-100">

                @forelse ($courses as $course)
                    <tr class="transition hover:bg-gray-50">

                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $course->id }}
                        </td>

                        <td class="px-5 py-4 text-sm font-semibold text-gray-800">
                            {{ $course->name }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $course->duration }} days
                        </td>

                        <td class="px-5 py-4 text-sm font-medium text-gray-700">
                            Rs. {{ number_format((float) $course->fee, 2) }}
                        </td>

                        <td class="px-5 py-4 text-sm text-gray-600">
                            {{ $course->difficulty }}
                        </td>

                        <td class="px-5 py-4">
                            @if ($course->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-2">

                                <a href="{{ route('courses.show', $course) }}"
                                   class="rounded-md bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="rounded-md bg-amber-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('courses.destroy', $course) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-md bg-red-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-600 cursor-pointer">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 bg-gray-50 px-6 py-4">
        <p class="text-sm text-gray-500">
            Training Institute - Course Management
        </p>
    </div>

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
                        <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                            No courses found.
                        </td>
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
                    <td colspan="7" class="px-5 py-10 text-center text-red-500">
                        Unable to load courses. Please try again.
                    </td>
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

        const active = Number(course.is_active);

        return `
            <tr class="transition hover:bg-gray-50">

                <td class="px-5 py-4 text-sm text-gray-600">
                    ${escapeHTML(course.id)}
                </td>

                <td class="px-5 py-4 text-sm font-semibold text-gray-800">
                    ${escapeHTML(course.name)}
                </td>

                <td class="px-5 py-4 text-sm text-gray-600">
                    ${escapeHTML(course.duration)} days
                </td>

                <td class="px-5 py-4 text-sm font-medium text-gray-700">
                    Rs. ${Number(course.fee).toFixed(2)}
                </td>

                <td class="px-5 py-4 text-sm text-gray-600">
                    ${escapeHTML(course.difficulty)}
                </td>

                <td class="px-5 py-4">
                    <span class="rounded-full ${active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'} px-3 py-1 text-xs font-semibold">
                        ${active ? 'Active' : 'Inactive'}
                    </span>
                </td>

                <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">

                        <a href="/courses/${encodeURIComponent(course.id)}"
                           class="rounded-md bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                            View
                        </a>

                        <a href="/courses/${encodeURIComponent(course.id)}/edit"
                           class="rounded-md bg-amber-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                            Edit
                        </a>

                        <form action="/courses/${encodeURIComponent(course.id)}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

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

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        const search = this.value;

        searchTimeout = setTimeout(() => {
            searchCourses(search);
        }, 300);
    });
</script>

@endsection
