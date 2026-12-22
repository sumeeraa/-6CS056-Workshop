@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Course Details
        </h1>

        <p class="mt-2 text-gray-500">
            View complete information about this course.
        </p>
    </div>

    <x-alert type="success">
        {{ session('success') }}
    </x-alert>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-md">

        <div class="border-b border-gray-200 bg-gray-100 px-6 py-5">

            <h2 class="text-2xl font-bold text-gray-800">
                {{ $course->name }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Course ID: {{ $course->id }}
            </p>

        </div>

        <div class="space-y-6 p-6">

            <div>
                <p class="text-sm font-semibold text-gray-500">
                    Description
                </p>

                <p class="mt-2 leading-relaxed text-gray-800">
                    {{ $course->description ?? 'No description provided' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Duration
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-800">
                        {{ $course->duration }} days
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Course Fee
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-800">
                        {{ number_format((float) $course->fee, 2) }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Difficulty
                    </p>

                    <p class="mt-2 text-lg font-semibold text-gray-800">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Course Status
                    </p>

                    @if($course->is_active)
                        <span class="mt-2 inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                            Active
                        </span>
                    @else
                        <span class="mt-2 inline-block rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                            Inactive
                        </span>
                    @endif
                </div>

            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 bg-gray-50 px-6 py-5">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 font-semibold text-gray-700 transition hover:bg-gray-100">
                Back to Courses
            </a>

            <x-delete-form :route="route('courses.destroy', $course)" />

        </div>

    </div>

</div>

@endsection
