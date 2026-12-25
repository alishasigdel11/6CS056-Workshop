<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a href="/" class="text-xl font-bold tracking-wide">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">

            @guest
                <a href="/register"
                   class="px-4 py-2 rounded-md hover:bg-gray-700 transition">
                    Register
                </a>

                <a href="/login"
                   class="px-4 py-2 rounded-md hover:bg-gray-700 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="/courses"
                   class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->is('courses*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="/students"
                   class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->is('students*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <form method="POST" action="/logout">
                    @csrf

                    <button type="submit"
                            class="px-4 py-2 rounded-md hover:bg-red-700 transition cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
