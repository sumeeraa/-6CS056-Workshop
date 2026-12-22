<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login | Training Institute</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-8">

    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl">

        <div class="bg-gray-900 px-8 py-8 text-center">

            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-600 text-3xl text-white">
                ✓
            </div>

            <h1 class="text-3xl font-bold text-white">
                Welcome Back!
            </h1>

            <p class="mt-2 text-sm text-gray-300">
                Login to your Training Institute account
            </p>

        </div>

        <div class="p-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Enter your email"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-blue-600 py-3 font-semibold text-white shadow-sm transition duration-200 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2">
                    Login
                </button>

            </form>

            <p class="mt-7 text-center text-sm text-gray-600">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="font-semibold text-blue-600 transition hover:text-blue-700 hover:underline">
                    Register here
                </a>
            </p>

        </div>

        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 text-center">
            <p class="text-xs text-gray-500">
                Training Institute Management System
            </p>
        </div>

    </div>

</body>
</html>
