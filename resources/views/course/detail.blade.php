<x-layouts.app title="Course Details">

    <div class="mx-auto w-full max-w-4xl space-y-6">

        <!-- Page Header -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                Course Details
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                View the information about this course.
            </p>
        </div>

        <!-- Course Details Card -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <!-- Card Header -->
            <div class="border-b border-gray-200 bg-gray-50 px-5 py-5 sm:px-8">

                <h2 class="text-xl font-bold text-gray-900">
                    {{ $course->name }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Course ID: #{{ $course->id }}
                </p>

            </div>

            <!-- Course Information -->
            <div class="grid grid-cols-1 gap-6 p-5 sm:p-8 md:grid-cols-2">

                <!-- Course ID -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course ID
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->id }}
                    </p>
                </div>

                <!-- Course Name -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course Name
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->name }}
                    </p>
                </div>

                <!-- Duration -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Duration
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <!-- Fee -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course Fee
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ number_format($course->fee, 2) }}
                    </p>
                </div>

                <!-- Difficulty -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Difficulty
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <!-- Active Status -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Status
                    </p>

                    <div class="mt-2">
                        @if($course->is_active)
                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                                Active
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-600">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500">
                        Description
                    </p>

                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-700">
                        {{ $course->description ?: 'No description provided.' }}
                    </p>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-5 py-5 sm:flex-row sm:items-center sm:px-8">

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                >
                    Edit Course
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto"
                >
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
