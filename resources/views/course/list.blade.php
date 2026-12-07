<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Course Search --}}
    <div class="form-group" style="margin: 25px 0 20px;">
        <label for="course-search"
               style="display: block; margin-bottom: 8px;">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            maxlength="255"
            style="width: 100%;
                   max-width: 400px;
                   padding: 10px;
                   border: 1px solid #ccc;
                   border-radius: 5px;"
        >
    </div>

    {{-- Course Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    {{-- Workshop 5 - JavaScript Course Search --}}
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

                // Check server response
                if (!response.ok) {
                    throw new Error(
                        `Server error: ${response.status}`
                    );
                }

                // Convert response to JSON
                const courses = await response.json();

                // Ignore outdated responses
                if (controller.signal.aborted ||
                    courseController !== controller) {
                    return;
                }

                // Display no results message
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Update course table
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
                        <td colspan="7" style="color: red;">
                            Unable to load courses.
                            Please try again.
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

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="${escapeHtml(courseUrl)}">
                            View
                        </a>

                        <a href="${escapeHtml(courseUrl)}/edit">
                            Edit
                        </a>

                        <form
                            action="${escapeHtml(courseUrl)}"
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

                            <button type="submit" class="btn">
                                Delete
                            </button>

                        </form>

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
