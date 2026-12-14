<x-layouts.app title="Student Details">

    <div class="mx-auto w-full max-w-4xl space-y-6">

        <!-- Page Header -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                Student Details
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                View the student's personal information.
            </p>
        </div>

        <!-- Student Details Card -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <!-- Card Header -->
            <div class="border-b border-gray-200 bg-gray-50 px-5 py-5 sm:px-8">

                <h2 class="break-words text-xl font-bold text-gray-900">
                    {{ $student->name }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Student ID: #{{ $student->id }}
                </p>

            </div>

            <!-- Student Information -->
            <div class="grid grid-cols-1 gap-6 p-5 sm:p-8 md:grid-cols-2">

                <!-- Student ID -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Student ID
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->id }}
                    </p>
                </div>

                <!-- Full Name -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Full Name
                    </p>

                    <p class="mt-1 break-words text-base font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <!-- Email -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Email Address
                    </p>

                    <p class="mt-1 break-all text-base font-semibold text-gray-900">
                        {{ $student->email }}
                    </p>
                </div>

                <!-- Phone -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Phone Number
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->phone ?: 'Not provided' }}
                    </p>
                </div>

                <!-- Date of Birth -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Date of Birth
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                    </p>
                </div>

                <!-- Age -->
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Age
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500">
                        Address
                    </p>

                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-700">
                        {{ $student->address ?: 'Not provided' }}
                    </p>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-5 py-5 sm:flex-row sm:items-center sm:px-8">

                <a
                    href="{{ route('students.edit', $student) }}"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                >
                    Edit Student
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 sm:w-auto"
                >
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
