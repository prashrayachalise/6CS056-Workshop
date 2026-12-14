<x-layouts.app title="Edit Student">

    <div class="mx-auto w-full max-w-2xl">

        <!-- Page Heading -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">
                Edit Student
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Update the existing student's information.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

            <form action="{{ route('students.update', $student) }}"
                  method="POST"
                  class="space-y-2">

                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <!-- Action Buttons -->
                <div class="flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center">

                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.show', $student) }}"
                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:w-auto"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
