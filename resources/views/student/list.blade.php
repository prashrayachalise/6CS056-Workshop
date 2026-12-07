<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Student Search --}}
    <div class="form-group" style="margin: 25px 0 20px;">

        <label for="student-search"
               style="display: block; margin-bottom: 8px;">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
            maxlength="255"
            style="width: 100%;
                   max-width: 400px;
                   padding: 10px;
                   border: 1px solid #ccc;
                   border-radius: 5px;"
        >

    </div>

    {{-- Student Table --}}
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

            <tr>
                <td colspan="5">Loading students...</td>
            </tr>

        </tbody>
    </table>

    {{-- Pagination Controls --}}
    <div id="student-pagination"
         style="display: flex;
                align-items: center;
                gap: 20px;
                margin-top: 25px;">

        <button
            type="button"
            id="student-previous"
            class="btn"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="student-next"
            class="btn"
            disabled
        >
            Next
        </button>

    </div>

    <p id="student-total" style="margin-top: 15px;"></p>

    <style>
        #student-pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

    {{-- Workshop 5 - Student Search and Pagination --}}
    <script>

        const studentSearch = document.querySelector(
            '#student-search'
        );

        const studentTableBody = document.querySelector(
            '#student-table-body'
        );

        const previousButton = document.querySelector(
            '#student-previous'
        );

        const nextButton = document.querySelector(
            '#student-next'
        );

        const pageLabel = document.querySelector(
            '#student-page'
        );

        const studentTotal = document.querySelector(
            '#student-total'
        );

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Request cancellation and debouncing
        let studentController = null;
        let studentSearchTimeout = null;

        const studentDataUrl = @json(route('students.data'));
        const studentsUrl = @json(route('students.index'));
        const csrfToken = @json(csrf_token());

        // Escape HTML for safe rendering
        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = String(value ?? '');

            return element.innerHTML
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            // Get the search term
            const search = studentSearch.value.trim();

            // Build URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            // Disable pagination while loading
            previousButton.disabled = true;
            nextButton.disabled = true;

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        Loading students...
                    </td>
                </tr>
            `;

            try {

                // Send request to Laravel
                const response = await fetch(
                    `${studentDataUrl}?${params.toString()}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Check server response
                if (!response.ok) {

                    throw new Error(
                        `Server error: ${response.status}`
                    );

                }

                // Convert response into JSON
                const data = await response.json();

                // Ignore outdated responses
                if (controller.signal.aborted ||
                    studentController !== controller) {
                    return;
                }

                // Render student rows
                studentTableBody.innerHTML =
                    renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

                // Display total matching students
                studentTotal.textContent =
                    `Total students: ${data.total}`;

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                if (studentController !== controller) {
                    return;
                }

                console.error(
                    'Unable to load students:',
                    error
                );

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" style="color: red;">
                            Unable to load students.
                            Please try again.
                        </td>
                    </tr>
                `;

                studentTotal.textContent = '';

                previousButton.disabled = true;
                nextButton.disabled = true;

                pageLabel.textContent = 'Page unavailable';

            }

        }

        // Convert student JSON data into HTML rows
        function renderStudents(data) {

            // Handle empty search results
            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5">
                            No students found.
                        </td>
                    </tr>
                `;

            }

            let studentTableRows = '';

            data.students.forEach(student => {

                const studentId =
                    encodeURIComponent(student.id);

                const studentUrl =
                    `${studentsUrl}/${studentId}`;

                studentTableRows += `
                    <tr>

                        <td>
                            ${escapeHtml(student.id)}
                        </td>

                        <td>
                            ${escapeHtml(student.name)}
                        </td>

                        <td>
                            ${escapeHtml(student.email)}
                        </td>

                        <td>
                            ${escapeHtml(student.phone)}
                        </td>

                        <td>

                            <a href="${escapeHtml(studentUrl)}">
                                View
                            </a>

                            <a href="${escapeHtml(studentUrl)}/edit">
                                Edit
                            </a>

                            <form
                                action="${escapeHtml(studentUrl)}"
                                method="POST"
                                class="inline-form"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${escapeHtml(csrfToken)}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button
                                    type="submit"
                                    class="btn"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>
                `;

            });

            return studentTableRows;

        }

        // Update pagination controls
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            // Disable Previous on the first page
            previousButton.disabled =
                currentStudentPage <= 1;

            // Disable Next on the last page
            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

            // Display current page
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

        }

        // Load students when the page opens
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                loadStudents(1);

            }
        );

        // Next page event
        nextButton.addEventListener(
            'click',
            function () {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            }
        );

        // Previous page event
        previousButton.addEventListener(
            'click',
            function () {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            }
        );

        // Debounced student search
        studentSearch.addEventListener(
            'input',
            function () {

                // Cancel previous timeout
                clearTimeout(studentSearchTimeout);

                // Cancel previous request
                if (studentController) {
                    studentController.abort();
                }

                previousButton.disabled = true;
                nextButton.disabled = true;

                // Search after 300 milliseconds
                studentSearchTimeout = setTimeout(() => {

                    // Searching always starts from page 1
                    loadStudents(1);

                }, 300);

            }
        );

    </script>

</x-layouts.app>
