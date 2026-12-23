<x-layouts.app title="Create Course">
    <div class="mx-auto w-full md:max-w-3xl">
        <x-page-header label="Courses" title="Create Course" description="Name, duration, fee and difficulty are required." />

        <form action="{{ route('courses.store') }}" method="POST"
              class="space-y-5 rounded-3xl border border-cream-200 bg-white p-5 shadow-sm md:p-8">
            @csrf
            @include('course._form')
            <div class="flex flex-col gap-3 border-t border-cream-200 pt-5 sm:flex-row">
                <x-button type="submit">Create Course</x-button>
                <x-button :href="route('courses.index')" variant="secondary">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>
