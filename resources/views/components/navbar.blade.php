<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        <a href="{{ url('/') }}" class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-gray-200 hover:bg-gray-700">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-200' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200' }}">
                    Login
                </a>
            @endguest

        </div>
    </div>
</nav>