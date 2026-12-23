<x-layouts.app title="Log In">
    <div class="mx-auto grid w-full max-w-md grid-cols-1 overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-sm md:max-w-4xl md:grid-cols-2">
        <div class="bg-navy-900 p-6 text-white md:flex md:flex-col md:justify-center md:p-10">
            <p class="text-xs font-semibold tracking-widest text-clay-400 uppercase">Training Institute</p>
            <p class="mt-2 font-serif text-2xl font-bold md:text-4xl">Welcome back</p>
            <p class="mt-2 text-cream-100">Log in to manage your courses and students.</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST"
              class="space-y-4 p-6 md:p-10">
            <h1 class="font-serif text-2xl font-bold">Log In</h1>

            @csrf
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-button type="submit" class="w-full">Log In</x-button>

            <p class="text-sm">
                <a href="{{ route('register') }}" class="font-medium text-clay-600 hover:underline">Need an account? Register</a>
            </p>
        </form>
    </div>
</x-layouts.app>
