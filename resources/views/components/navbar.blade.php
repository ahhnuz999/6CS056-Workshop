<nav class="bg-gray-900 text-white">
    <div class="w-full max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold whitespace-nowrap">Training Institute</a>

        <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
        @auth
            <a href="{{ route('students.index') }}"
                class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">Students</a>

            <a href="{{ route('courses.index') }}"
                class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">Courses</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 cursor-pointer">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">Login</a>
        @endguest
        </div>
    </div>
</nav>