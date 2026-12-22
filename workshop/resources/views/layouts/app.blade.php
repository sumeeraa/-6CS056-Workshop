<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    @include('components.navbar')

    <main class="w-full max-w-7xl mx-auto flex-1 px-4 py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
