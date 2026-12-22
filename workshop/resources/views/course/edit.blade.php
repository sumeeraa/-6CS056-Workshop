@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Edit Course
        </h1>

        <p class="mt-2 text-gray-500">
            Update the course information using the form below.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form action="{{ route('courses.update', $course) }}" method="POST">

            @method('PUT')

            @include('course._form')

        </form>

    </div>

</div>

@endsection
