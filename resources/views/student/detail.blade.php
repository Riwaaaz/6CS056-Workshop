<x-layouts.app title="Student Details">
    <div class="mx-auto w-full md:max-w-4xl">
        <x-page-header label="Students" title="Student Details">
            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button :href="route('students.edit', $student)">Edit Student</x-button>
                <x-button :href="route('students.index')" variant="secondary">Back to Students</x-button>
            </div>
        </x-page-header>

        <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-sm">
            <div class="bg-navy-900 p-5 text-white md:px-8 md:py-6">
                <p class="text-sm text-clay-400">ID {{ $student->id }}</p>
                <p class="mt-1 font-serif text-2xl font-bold wrap-anywhere">{{ $student->name }}</p>
            </div>

            <dl class="grid grid-cols-1 gap-5 p-5 md:grid-cols-2 md:gap-8 md:p-8">
                <div>
                    <dt class="text-sm text-navy-600">Email</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Phone</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $student->phone }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-navy-600">Address</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $student->address }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Date of Birth</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-navy-600">Age</dt>
                    <dd class="mt-1 text-lg font-semibold wrap-anywhere text-navy-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
