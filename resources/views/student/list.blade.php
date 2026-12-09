
<x-layouts.app title="Students">

    <h1>Students</h1>
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            class="search-input"
            placeholder="Search students..."
        >
    </div>
        {{-- Button to create a new student --}}
    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Student table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">

            {{-- Students will be loaded using Fetch API --}}

        </tbody>
    </table>

    {{-- Pagination controls (Workshop 5 - Section 3.6) --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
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
                    <tr>
                        <td colspan="5">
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
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

            } else {

                // Create a table row for each student.
                data.students.forEach(student => {

                    studentTableRows += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone ?? '')}</td>

                            <td>
                                <a href="/students/${student.id}">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit">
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
