<nav class="w-full bg-gray-900 text-white shadow-md">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        <!-- Application Brand -->
        <a href="/"
           class="text-xl font-bold tracking-tight text-white transition hover:text-blue-300">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-wrap items-center gap-2 sm:gap-3">

            <!-- Guest Navigation -->
            @guest
                <a href="{{ route('login') }}"
                   @class([
                       'rounded-lg px-4 py-2 text-sm font-medium transition',
                       'bg-blue-600 text-white' => request()->routeIs('login'),
                       'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('login'),
                   ])
                   @if(request()->routeIs('login')) aria-current="page" @endif>
                    Login
                </a>

                <a href="{{ route('register') }}"
                   @class([
                       'rounded-lg px-4 py-2 text-sm font-medium transition',
                       'bg-blue-600 text-white' => request()->routeIs('register'),
                       'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('register'),
                   ])
                   @if(request()->routeIs('register')) aria-current="page" @endif>
                    Register
                </a>
            @endguest

            <!-- Authenticated User Navigation -->
            @auth
                <a href="{{ route('courses.index') }}"
                   @class([
                       'rounded-lg px-3 py-2 text-sm font-medium transition sm:px-4',
                       'bg-blue-600 text-white' => request()->routeIs('courses.*'),
                       'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('courses.*'),
                   ])
                   @if(request()->routeIs('courses.*')) aria-current="page" @endif>
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   @class([
                       'rounded-lg px-3 py-2 text-sm font-medium transition sm:px-4',
                       'bg-blue-600 text-white' => request()->routeIs('students.*'),
                       'text-gray-200 hover:bg-gray-800 hover:text-white' => !request()->routeIs('students.*'),
                   ])
                   @if(request()->routeIs('students.*')) aria-current="page" @endif>
                    Students
                </a>

                <!-- Logged-in User Name -->
                <span class="max-w-40 truncate px-2 py-2 text-sm text-gray-300"
                      title="{{ Auth::user()->name }}">
                    {{ Auth::user()->name }}
                </span>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}"
                      method="POST"
                      class="m-0">
                    @csrf

                    <button type="submit"
                            class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 focus:ring-offset-gray-900">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
