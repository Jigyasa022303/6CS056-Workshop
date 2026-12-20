
<nav class="bg-slate-900 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap items-center justify-between gap-4 py-4">

            {{-- Brand / Logo --}}
            <a href="/"
               class="flex items-center gap-3 group">

                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-md">
                    S
                </div>

                <div>
                    <span class="block text-lg font-bold text-white tracking-wide">
                        Student Portal
                    </span>
                    <span class="block text-xs text-slate-400">
                        Management System
                    </span>
                </div>

            </a>

            {{-- Navigation links --}}
            <div class="flex flex-wrap items-center gap-2">

                <a href="/"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition
                   {{ request()->is('/') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Home
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Students
                    </a>
                @endauth

            </div>

            {{-- Logout --}}
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-white text-slate-900 text-sm font-semibold hover:bg-blue-50 hover:text-blue-700 transition shadow-sm">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
