<x-layouts.app title="Courses">

    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                    Courses
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Manage and search your Training Institute courses.
                </p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
            >
                + Create Course
            </a>

        </div>

        <!-- Success Alert -->
        <x-alert />

        <!-- Main Listing Card -->
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <!-- Search Section -->
            <div class="border-b border-gray-200 p-4 sm:p-6">

                <label
                    for="course-search"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    autocomplete="off"
                    maxlength="255"
                    class="block w-full max-w-md rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >

                <p class="mt-2 text-xs text-gray-500">
                    Search for courses by name.
                </p>

            </div>

            <!-- Responsive Table -->
            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[760px] border-collapse text-left text-sm">

                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">

                        <tr>
                            <th class="px-5 py-4">ID</th>
                            <th class="px-5 py-4">Name</th>
                            <th class="px-5 py-4">Duration</th>
                            <th class="px-5 py-4">Fee</th>
                            <th class="px-5 py-4">Difficulty</th>
                            <th class="px-5 py-4">Active</th>
                            <th class="px-5 py-4">Actions</th>
                        </tr>

                    </thead>

                    <tbody
                        id="course-results"
                        class="divide-y divide-gray-100 bg-white"
                    >

                        @forelse($courses as $course)

                            <tr class="transition-colors hover:bg-gray-50">

                                <!-- ID -->
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                    {{ $course->id }}
                                </td>

                                <!-- Name -->
                                <td class="px-5 py-4 font-semibold text-gray-900">
                                    {{ $course->name }}
                                </td>

                                <!-- Duration -->
                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $course->duration }} weeks
                                </td>

                                <!-- Fee -->
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                    {{ number_format($course->fee, 2) }}
                                </td>

                                <!-- Difficulty -->
                                <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                    {{ $course->difficulty }}
                                </td>

                                <!-- Status -->
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($course->is_active)
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Inactive
                                        </span>
                                    @endif

                                </td>

                                <!-- Actions -->
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-2 whitespace-nowrap">

                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100"
                                        >
                                            Edit
                                        </a>

                                        <x-delete-form
                                            :action="route('courses.destroy', $course)"
                                        />

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="7"
                                    class="px-5 py-12 text-center text-sm text-gray-500"
                                >
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

    <!-- Workshop 5 - JavaScript Course Search -->
    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        const csrfToken = @json(csrf_token());
        const searchUrl = @json(route('courses.search'));
        const coursesUrl = @json(route('courses.index'));

        // Escape HTML to prevent unsafe content
        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = String(value ?? '');

            return element.innerHTML
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Cancel previous request
            if (courseController) {
                courseController.abort();
            }

            const controller = new AbortController();
            courseController = controller;

            // Build search parameters
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send request to Laravel
                const response = await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        `Server error: ${response.status}`
                    );
                }

                // Convert response to JSON
                const courses = await response.json();

                // Ignore outdated responses
                if (
                    controller.signal.aborted ||
                    courseController !== controller
                ) {
                    return;
                }

                // Display no results
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td
                                colspan="7"
                                class="px-5 py-12 text-center text-sm text-gray-500"
                            >
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Update the course table
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                if (courseController !== controller) {
                    return;
                }

                console.error('Course search failed:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td
                            colspan="7"
                            class="px-5 py-12 text-center text-sm font-medium text-red-600"
                        >
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

            }

        }

        // Build an individual course table row
        function buildTableRow(course) {

            const courseId = encodeURIComponent(course.id);
            const courseUrl = `${coursesUrl}/${courseId}`;

            const fee = Number(course.fee).toLocaleString(
                'en-US',
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );

            const activeBadge = course.is_active
                ? `<span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                       Active
                   </span>`
                : `<span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                       Inactive
                   </span>`;

            return `
                <tr class="transition-colors hover:bg-gray-50">

                    <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                        ${escapeHtml(course.id)}
                    </td>

                    <td class="px-5 py-4 font-semibold text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                        ${escapeHtml(course.duration)} weeks
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                        ${fee}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4">
                        ${activeBadge}
                    </td>

                    <td class="px-5 py-4">

                        <div class="flex items-center gap-2 whitespace-nowrap">

                            <a
                                href="${escapeHtml(courseUrl)}"
                                class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                View
                            </a>

                            <a
                                href="${escapeHtml(courseUrl)}/edit"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100"
                            >
                                Edit
                            </a>

                            <form
                                action="${escapeHtml(courseUrl)}"
                                method="POST"
                                class="inline-flex"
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
                                    class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;

        }

        // Debounced search event
        searchInput.addEventListener('input', function () {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Cancel any active request
            if (courseController) {
                courseController.abort();
            }

            const search = this.value;

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(() => {

                searchCourses(search);

            }, 300);

        });

    </script>

</x-layouts.app>
