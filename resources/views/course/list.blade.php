<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-gray-500">View and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Add Course</a>
    </div>

    <div class="mb-4 w-full sm:max-w-sm">
        <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Search by course name...">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="{{ route('courses.show', $course) }}" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr class="border-t border-gray-200 hover:bg-gray-50"><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
            @endforelse
        </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Cancel the previous request if it is still running.
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController.
            courseController = new AbortController();

            // Build the search URL.
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                // Send the request to Laravel.
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check whether the response was successful.
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert the response into JSON.
                const courses = await response.json();

                // Clear the existing table rows.
                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                // Create a row for each returned course.
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore requests cancelled by AbortController.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        // Build a table row for each course.
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.duration}</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/courses/${course.id}" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">Edit</a>

                        <form action="/courses/${course.id}"
                            method="POST"
                            class="inline-block"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="cursor-pointer rounded-md px-3 py-1.5 font-medium text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Escape text before inserting it into HTML.
        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[char]);
        }

        // Debounce the search input.
        searchInput.addEventListener('input', function () {

            // Clear the previous timeout.
            clearTimeout(searchTimeout);

            // Wait before sending another request.
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);

        });
    </script>
</x-layouts.app>