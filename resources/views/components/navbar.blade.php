
<nav class="navbar">
    <div class="navbar-container">

        <!-- Website Logo / Brand Name -->
        <a href="{{ route('courses.index') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">

            <!-- Links visible only when logged in -->
            @auth

                <a href="{{ route('courses.index') }}" class="nav-link">
                    Courses
                </a>

                <a href="{{ route('students.index') }}" class="nav-link">
                    Students
                </a>

                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Log Out
                    </button>
                </form>

            @endauth

            <!-- Links visible only when logged out -->
            @guest

                <a href="{{ route('register') }}" class="nav-link">
                    Register
                </a>

                <a href="{{ route('login') }}" class="login-btn">
                    Login
                </a>

            @endguest

        </div>
    </div>
</nav>
