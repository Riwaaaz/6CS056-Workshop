<x-layouts.app title="Courses">
    <x-page-header label="Manage" title="Courses" description="Search, view and manage your training courses.">
        <x-button :href="route('courses.create')">Create Course</x-button>
    </x-page-header>

    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-sm">
        <div class="border-b border-cream-200 p-4 md:flex md:items-center md:gap-4 md:p-6">
            <label for="course-search" class="block text-sm font-semibold whitespace-nowrap text-navy-900">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="mt-1 block w-full rounded-full border border-cream-300 bg-cream-50 px-4 py-2 focus:border-clay-400 focus:ring-2 focus:ring-clay-100 focus:outline-none md:mt-0 md:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-cream-100 text-xs tracking-wider text-navy-600 uppercase">
                    <tr>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Active</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Owner</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-cream-200 last:border-b-0 hover:bg-cream-50">
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">{{ $course->id }}</td>
                            <td class="px-4 py-4 md:px-6 min-w-40 font-serif text-base font-bold text-navy-900">{{ $course->name }}</td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-navy-100 text-navy-900' : 'bg-clay-100 text-clay-600' }}">{{ $course->is_active ? 'Yes' : 'No' }}</span></td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">{{ $course->user->name }} (ID {{ $course->user_id }})</td>
                            <td class="px-4 py-4 md:px-6 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-navy-600">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;          // used for debouncing
        let searchController = null; // used to cancel the previous request

        async function searchCourses(search) {
            // Cancel the previous request if it has not finished yet
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            // e.g. search=laravel
            const params = new URLSearchParams({ search: search.trim() });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                // Server errors (401, 403, 500 ...) do not throw by themselves
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                if (data.courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-navy-600">No courses found.</td>
                        </tr>`;
                    return;
                }

                courseResults.innerHTML = data.courses.map(buildTableRow).join('');
            } catch (error) {
                // An aborted request is expected: a newer search replaced it
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-red-600">Could not load courses. Please try again.</td>
                    </tr>`;
            }
        }

        // Debouncing: only search 300 ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        // Turns text into safe HTML (stops a course name like <script> running)
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr class="border-b border-cream-200 last:border-b-0 hover:bg-cream-50">
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">${course.id}</td>
                    <td class="px-4 py-4 md:px-6 min-w-40 font-serif text-base font-bold text-navy-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">${course.duration} weeks</td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">${fee}</td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap"><span class="rounded-full px-3 py-1 text-xs font-semibold ${course.is_active ? 'bg-navy-100 text-navy-900' : 'bg-clay-100 text-clay-600'}">${course.is_active ? 'Yes' : 'No'}</span></td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">${escapeHtml(course.user.name)} (ID ${course.user_id})</td>
                    <td class="px-4 py-4 md:px-6 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <x-button type="submit" variant="danger">Delete</x-button>
                        </form>
                    </td>
                </tr>`;
        }
    </script>
</x-layouts.app>
