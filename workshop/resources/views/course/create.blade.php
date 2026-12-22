@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Add New Course
        </h1>

        <p class="mt-2 text-gray-500">
            Fill in the details below to create a new course.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        @php
            $course = null;
        @endphp

        <form action="{{ route('courses.store') }}" method="POST">

            @include('course._form')

        </form>

    </div>

</div>

@endsection
