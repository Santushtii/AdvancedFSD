<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-gray-500">View and manage enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Add Student</a>
    </div>

    <div class="mb-4 w-full sm:max-w-sm">
        <label for="student-search" class="block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Search students...">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students are loaded using the Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3 sm:justify-end">
        <button type="button" id="student-previous" disabled
                class="inline-block cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">Page 1</span>

        <button type="button" id="student-next" disabled
                class="inline-block cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>

    <script>

        // Pagination state variables.
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // AbortController for cancelling previous requests.
        let studentController = null;

        // Timeout variable for debouncing.
        let studentSearchTimeout;


        // Load student data from Laravel.
        async function loadStudents(page = 1) {

            // Abort the previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create a new controller.
            studentController = new AbortController();

            // Get the search value.
            const search = document.querySelector('#student-search').value;

            // Build the URL.
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {

                // Send Fetch request.
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status.
                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                // Convert response into JSON.
                const data = await response.json();

                // Render student records.
                renderStudents(data);

                // Update pagination variables.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination buttons.
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        // Render students inside the table.
        function renderStudents(data) {

            let studentTableRows = '';

            // Display message if no students are found.
            if (data.students.length === 0) {

                studentTableRows = `
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

            } else {

                // Create a table row for each student.
                data.students.forEach(student => {

                    studentTableRows += `
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.name)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone ?? '')}</td>

                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="/students/${student.id}" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit" class="rounded-md px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-50">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    `;

                });
            }

            // Display the generated rows.
            document.querySelector('#student-table-body').innerHTML =
                studentTableRows;
        }


        // Escape student text before inserting it into HTML.
        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[char]);
        }


        // Update pagination buttons and page number.
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display current page.
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }


        // Load the first page when the page opens.
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });


        // Next button functionality.
        document.querySelector('#student-next').addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });


        // Previous button functionality.
        document.querySelector('#student-previous').addEventListener('click', function () {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });


        // Debounced student search.
        document.querySelector('#student-search').addEventListener('input', function () {

            // Cancel the previous timeout.
            clearTimeout(studentSearchTimeout);

            // Start a new timeout.
            studentSearchTimeout = setTimeout(() => {

                // Search results always start from page 1.
                loadStudents(1);

            }, 400);

        });

    </script>
</x-layouts.app>