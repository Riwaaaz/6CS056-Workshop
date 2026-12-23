<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full md:max-w-3xl">
        <x-page-header label="Students" title="Edit Student" description="Name, email and phone are required." />

        <form action="{{ route('students.update', $student) }}" method="POST"
              class="space-y-5 rounded-3xl border border-cream-200 bg-white p-5 shadow-sm md:p-8">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />
            <div class="flex flex-col gap-3 border-t border-cream-200 pt-5 sm:flex-row">
                <x-button type="submit">Update Student</x-button>
                <x-button :href="route('students.show', $student)" variant="secondary">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>
