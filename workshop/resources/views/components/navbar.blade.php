
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-8">

            <a href="{{ route('courses.index') }}"
               class="text-xl font-bold text-white">
                Training Institute
            </a>

            @guest
                <div class="flex flex-wrap items-center gap-4">

                    <a href="{{ route('register') }}"
                       class="{{ request()->routeIs('register') ? 'text-blue-400 font-bold' : 'text-gray-300 hover:text-white' }} transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="{{ request()->routeIs('login') ? 'text-blue-400 font-bold' : 'text-gray-300 hover:text-white' }} transition">
                        Login
                    </a>

                </div>
            @endguest

            @auth
                <div class="flex flex-wrap items-center gap-4">

                    <a href="{{ route('courses.index') }}"
                       class="{{ request()->routeIs('courses.*') ? 'text-blue-400 font-bold border-b-2 border-blue-400' : 'text-gray-300 hover:text-white' }} transition py-1">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="{{ request()->routeIs('students.*') ? 'text-blue-400 font-bold border-b-2 border-blue-400' : 'text-gray-300 hover:text-white' }} transition py-1">
                        Students
                    </a>

                </div>
            @endauth

        </div>

        @auth
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">

                <span class="text-gray-300 text-sm">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition cursor-pointer">
                        Log Out
                    </button>
                </form>

            </div>
        @endauth

    </div>
</nav>
