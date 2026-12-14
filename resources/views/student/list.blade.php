<x-layouts.app title="Students">

    <div class="space-y-6">

        <!-- Page heading and create action -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                    Students
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Search, view, and manage students at the Training Institute.
                </p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
            >
                + Create Student
            </a>
        </div>

        <x-alert />

        <!-- Search, student table, and pagination -->
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <!-- Search -->
            <div class="border-b border-gray-200 p-4 sm:p-6">
                <label for="student-search" class="mb-2 block text-sm font-semibold text-gray-700">
                    Search Students
                </label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email or phone..."
                    autocomplete="off"
                    maxlength="255"
                    class="block w-full max-w-md rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
                <p class="mt-2 text-xs text-gray-500">
                    Results update automatically as you type.
                </p>
            </div>

            <!-- Scrollable table -->
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                        <tr>
                            <th scope="col" class="px-5 py-4">ID</th>
                            <th scope="col" class="px-5 py-4">Name</th>
                            <th scope="col" class="px-5 py-4">Email</th>
                            <th scope="col" class="px-5 py-4">Phone</th>
                            <th scope="col" class="px-5 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100 bg-white">
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                id="student-pagination"
                class="flex flex-col gap-3 border-t border-gray-200 px-4 py-4 sm:flex-row sm:items-center sm:gap-4 sm:px-6"
            >
                <button
                    type="button"
                    id="student-previous"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-40 sm:w-auto"
                    disabled
                >
                    Previous
                </button>

                <span id="student-page" class="text-center text-sm font-medium text-gray-600">
                    Page 1 of 1
                </span>

                <button
                    type="button"
                    id="student-next"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-40 sm:w-auto"
                    disabled
                >
                    Next
                </button>

                <p id="student-total" class="text-center text-sm text-gray-500 sm:ml-auto">
                </p>
            </div>

        </section>
    </div>

    {{-- Workshop 5 - Student Search and Pagination (existing behavior retained) --}}
    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');
        const studentTotal = document.querySelector('#student-total');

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

            const search = studentSearch.value.trim();
            const params = new URLSearchParams({ search: search, page: page });

            // Disable pagination while loading
            previousButton.disabled = true;
            nextButton.disabled = true;

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                        Loading students...
                    </td>
                </tr>
            `;

            try {
                const response = await fetch(
                    `${studentDataUrl}?${params.toString()}`,
                    {
                        signal: controller.signal,
                        headers: { 'Accept': 'application/json' }
                    }
                );

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                // Ignore outdated responses
                if (controller.signal.aborted || studentController !== controller) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentTotal.textContent = `Total students: ${data.total}`;

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                if (studentController !== controller) {
                    return;
                }

                console.error('Unable to load students:', error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm font-medium text-red-600">
                            Unable to load students. Please try again.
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
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                const studentId = encodeURIComponent(student.id);
                const studentUrl = `${studentsUrl}/${studentId}`;

                studentTableRows += `
                    <tr class="transition-colors hover:bg-gray-50">
                        <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                            ${escapeHtml(student.id)}
                        </td>
                        <td class="px-5 py-4 font-semibold text-gray-900">
                            ${escapeHtml(student.name)}
                        </td>
                        <td class="px-5 py-4 text-gray-600">
                            ${escapeHtml(student.email)}
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                            ${escapeHtml(student.phone)}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <a
                                    href="${escapeHtml(studentUrl)}"
                                    class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                >View</a>

                                <a
                                    href="${escapeHtml(studentUrl)}/edit"
                                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100"
                                >Edit</a>

                                <form
                                    action="${escapeHtml(studentUrl)}"
                                    method="POST"
                                    class="inline-flex"
                                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                                >
                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="${escapeHtml(csrfToken)}"
                                    >
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button
                                        type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700"
                                    >Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load students when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next page event
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous page event
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced student search
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            previousButton.disabled = true;
            nextButton.disabled = true;

            // Search after 300 milliseconds; always start from page 1
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>
