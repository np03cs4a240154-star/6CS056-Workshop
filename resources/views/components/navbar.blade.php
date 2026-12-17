<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 py-4 md:flex-row md:items-center md:justify-between">

            <a href="/courses" class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            @auth
                <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                    <a href="/courses" class="hover:text-blue-300 transition">
                        Courses
                    </a>

                    <a href="/students" class="hover:text-blue-300 transition">
                        Students
                    </a>

                    <span class="text-gray-300">
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="rounded-md bg-red-600 px-3 py-2 hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth

        </div>
    </div>
</nav>
