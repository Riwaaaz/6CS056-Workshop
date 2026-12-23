<nav class="border-b-4 border-clay-400 bg-navy-900 text-white">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-4 md:flex-row md:items-center md:justify-between md:px-8 lg:max-w-6xl">
        <a href="{{ url('/') }}" class="flex items-center gap-3 font-serif text-xl font-bold">
            <span class="rounded-lg bg-clay-400 px-2 py-1 text-sm text-navy-900">TI</span>
            Training Institute
        </a>
        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-cream-50 text-navy-900' : 'text-cream-100 hover:bg-navy-700' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-cream-50 text-navy-900' : 'text-cream-100 hover:bg-navy-700' }}">
                    Students
                </a>
                <span class="px-2 py-2 text-sm text-clay-400">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-full px-4 py-2 text-sm font-medium text-cream-100 hover:bg-navy-700">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('register') ? 'bg-cream-50 text-navy-900' : 'text-cream-100 hover:bg-navy-700' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('login') ? 'bg-cream-50 text-navy-900' : 'text-cream-100 hover:bg-navy-700' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
