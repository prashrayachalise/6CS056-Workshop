<nav style="background-color: #1f2937; padding: 15px 30px;">
    <div style="
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: auto;
    ">

        <!-- Application Name -->
        <a href="/" style="
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
        ">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div style="
            display: flex;
            align-items: center;
            gap: 20px;
        ">

            <!-- Links for guests -->
            @guest
                <a href="{{ route('login') }}"
                   style="color: white; text-decoration: none;">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   style="color: white; text-decoration: none;">
                    Register
                </a>
            @endguest

            <!-- Links for authenticated users -->
            @auth
                <a href="{{ route('courses.index') }}"
                   style="color: white; text-decoration: none;">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   style="color: white; text-decoration: none;">
                    Students
                </a>

                <!-- Logged-in User -->
                <span style="color: #d1d5db;">
                    {{ Auth::user()->name }}
                </span>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}"
                      method="POST"
                      style="margin: 0;">
                    @csrf

                    <button type="submit" style="
                        background-color: #dc2626;
                        color: white;
                        border: none;
                        padding: 8px 15px;
                        border-radius: 5px;
                        cursor: pointer;
                    ">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
