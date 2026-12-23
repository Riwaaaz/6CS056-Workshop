<x-layouts.app title="Home">
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center lg:gap-12">
        <div>
            <p class="text-xs font-semibold tracking-widest text-clay-600 uppercase">Students and courses</p>
            <h1 class="mt-3 font-serif text-4xl font-bold md:text-5xl">Training Institute Management System</h1>

            @auth
                <p class="mt-4 text-lg text-navy-600">Welcome back, {{ auth()->user()->name }}.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button :href="route('courses.index')">Go to Courses</x-button>
                    <x-button :href="route('students.index')" variant="secondary">Go to Students</x-button>
                </div>
            @endauth

            @guest
                <p class="mt-4 text-lg text-navy-600">Please log in or register to manage courses and students.</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button :href="route('login')">Log In</x-button>
                    <x-button :href="route('register')" variant="secondary">Register</x-button>
                </div>
            @endguest
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-3xl bg-navy-900 p-6 text-white sm:col-span-2 md:p-8">
                <h2 class="font-serif text-2xl font-bold">Courses</h2>
                <p class="mt-2 text-cream-100">Create courses, set the fee, duration and difficulty, and search them as you type.</p>
            </div>
            <div class="rounded-3xl bg-clay-100 p-6">
                <h2 class="font-serif text-xl font-bold">Students</h2>
                <p class="mt-2 text-navy-700">Keep contact details in one place.</p>
            </div>
            <div class="rounded-3xl border border-cream-200 bg-white p-6">
                <h2 class="font-serif text-xl font-bold">Accounts</h2>
                <p class="mt-2 text-navy-700">Each user manages their own courses.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
