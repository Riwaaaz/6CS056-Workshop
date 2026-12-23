<x-layouts.app title="Students">
    <x-page-header label="Manage" title="Students" description="Search, view and manage the students of the institute.">
        <x-button :href="route('students.create')">Create Student</x-button>
    </x-page-header>

    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-sm">
        <div class="border-b border-cream-200 p-4 md:flex md:items-center md:gap-4 md:p-6">
            <label for="student-search" class="block text-sm font-semibold whitespace-nowrap text-navy-900">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="mt-1 block w-full rounded-full border border-cream-300 bg-cream-50 px-4 py-2 focus:border-clay-400 focus:ring-2 focus:ring-clay-100 focus:outline-none md:mt-0 md:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-cream-100 text-xs tracking-wider text-navy-600 uppercase">
                    <tr>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-4 md:px-6 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-navy-600">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-center gap-4 text-sm text-navy-600 md:justify-end">
        <x-button type="button" id="student-previous" variant="secondary" disabled>
            Previous
        </x-button>
        <span id="student-page">
            Page 1
        </span>
        <x-button type="button" id="student-next" variant="secondary">
            Next
        </x-button>
    </div>

    <script>
        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null; // cancels the previous request
        let studentSearchTimeout;     // used for debouncing

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            // Current search value
            const search = studentSearchInput.value.trim();

            // Build the URL, e.g. /students/data?search=john&page=1
            const params = new URLSearchParams();
            if (search !== '') {
                params.append('search', search);
            }
            params.append('page', page);

            // Abort the previous request and create a new AbortController
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                // Cancelled because a newer request started: nothing to do
                if (error.name === 'AbortError') {
                    return;
                }

                // A genuine network or server error
                console.error(error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">Could not load students. Please try again.</td>
                    </tr>`;
            }
        }

        // Turns text into safe HTML (stops a name like <script> running)
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-navy-600">No students found.</td>
                    </tr>`;
                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-cream-200 last:border-b-0 hover:bg-cream-50">
                        <td class="px-4 py-4 md:px-6 whitespace-nowrap">${student.id}</td>
                        <td class="px-4 py-4 md:px-6 min-w-40 font-serif text-base font-bold text-navy-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-4 md:px-6 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-4 md:px-6 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-4 md:px-6 whitespace-nowrap">
                            <a href="/students/${student.id}" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">View</a>
                            <a href="/students/${student.id}/edit" class="mr-3 font-medium text-navy-700 underline decoration-clay-400 decoration-2 underline-offset-4 hover:text-clay-600">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <x-button type="submit" variant="danger">Delete</x-button>
                            </form>
                        </td>
                    </tr>`;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search: always starts from page 1
        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
