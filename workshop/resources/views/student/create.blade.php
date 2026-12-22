@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Add New Student
        </h1>

        <p class="mt-2 text-gray-500">
            Fill in the details below to register a new student.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        @php
            $student = null;
        @endphp

        <form action="{{ route('students.store') }}" method="POST">

            @include('student._form')

        </form>

    </div>

</div>

@endsection
