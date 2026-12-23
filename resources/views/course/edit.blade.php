<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full md:max-w-3xl">
        <x-page-header label="Courses" title="Edit Course" description="Name, duration, fee and difficulty are required." />

        <form action="{{ route('courses.update', $course) }}" method="POST"
              class="space-y-5 rounded-3xl border border-cream-200 bg-white p-5 shadow-sm md:p-8">
            @csrf
            @method('PUT')
            @include('course._form')
            <div class="flex flex-col gap-3 border-t border-cream-200 pt-5 sm:flex-row">
                <x-button type="submit">Update Course</x-button>
                <x-button :href="route('courses.show', $course)" variant="secondary">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>
