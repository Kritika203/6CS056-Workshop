<nav class="bg-navy-950 text-white shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ route('courses.index') }}" class="text-lg font-semibold tracking-tight text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}"
                   @class([
                       'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                       'bg-white/15 text-white' => request()->routeIs('register'),
                       'text-slate-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('register'),
                   ])>
                    Register
                </a>
                <a href="{{ route('login') }}"
                   @class([
                       'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                       'bg-white/15 text-white' => request()->routeIs('login'),
                       'text-slate-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('login'),
                   ])>
                    Login
                </a>
            @endguest
            @auth
                <a href="{{ route('students.index') }}"
                   @class([
                       'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                       'bg-white/15 text-white' => request()->routeIs('students.*'),
                       'text-slate-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('students.*'),
                   ])>
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   @class([
                       'rounded-md px-3 py-2 text-sm font-medium transition-colors',
                       'bg-white/15 text-white' => request()->routeIs('courses.*'),
                       'text-slate-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('courses.*'),
                   ])>
                    Courses
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                    @csrf
                    <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium text-slate-200 transition-colors hover:bg-white/10 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
