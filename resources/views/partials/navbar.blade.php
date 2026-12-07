
<nav>
    <a href="/" style="margin-right: 15px;">Home</a>

    @guest
        <a href="{{ route('register') }}" style="margin-right: 15px;">
            Register
        </a>

        <a href="{{ route('login') }}">
            Login
        </a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}" style="margin-right: 15px;">
            Courses
        </a>

        <a href="{{ route('students.index') }}" style="margin-right: 15px;">
            Students
        </a>

        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth
</nav>
