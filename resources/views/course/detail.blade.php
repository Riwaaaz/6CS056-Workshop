<x-layouts.app title="Course Details">
    <div class="mx-auto w-full md:max-w-4xl">
        <x-page-header label="Courses" title="Course Details">
            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button :href="route('courses.edit', $course)">Edit Course</x-button>
                <x-button :href="route('courses.index')" variant="secondary">Back to Courses</x-button>
            </div>
        </x-page-header>

        <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-sm">
            <div class="bg-navy-900 p-5 text-white md:px-8 md:py-6">
                <p class="text-sm text-clay-400">ID {{ $course->id }}</p>
                <p class="mt-1 font-serif text-2xl font-bold wrap-anywhere">{{ $course->name }}</p>
            </div>

            <dl class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2 md:gap-8 md:p-8">
                <div class="md:col-span-2">
                    <dt class="text-sm text-navy-600">Description</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $course->description }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Duration</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Fee</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Difficulty</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Active</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-navy-600">Owner</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $course->user->name }} (User ID {{ $course->user_id }})</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
