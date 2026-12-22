@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Student Details
        </h1>

        <p class="mt-2 text-gray-500">
            View complete information about this student.
        </p>
    </div>

    <x-alert type="success">
        {{ session('success') }}
    </x-alert>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-md">

        <div class="border-b border-gray-200 bg-gray-100 px-6 py-5">

            <h2 class="text-2xl font-bold text-gray-800">
                {{ $student->name }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Student ID: {{ $student->id }}
            </p>

        </div>

        <div class="space-y-6 p-6">

            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-sm font-semibold text-gray-500">
                    Email Address
                </p>

                <p class="mt-2 font-medium text-gray-800">
                    {{ $student->email }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Phone
                    </p>

                    <p class="mt-2 font-medium text-gray-800">
                        {{ $student->phone }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Age
                    </p>

                    <p class="mt-2 font-medium text-gray-800">
                        {{ $student->age }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Date of Birth
                    </p>

                    <p class="mt-2 font-medium text-gray-800">
                        {{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-500">
                        Address
                    </p>

                    <p class="mt-2 font-medium text-gray-800">
                        {{ $student->address ?? 'Not provided' }}
                    </p>
                </div>

            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 bg-gray-50 px-6 py-5">

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 font-semibold text-gray-700 transition hover:bg-gray-100">
                Back to Students
            </a>

            <x-delete-form :route="route('students.destroy', $student)" />

        </div>

    </div>

</div>

@endsection
