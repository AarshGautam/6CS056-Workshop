<nav class="navbar bg-gray-900 text-white shadow-sm">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-6">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white hover:text-gray-200 transition">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-3">
            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit"
                            class="btn w-full md:w-auto text-left md:text-center px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white transition cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
