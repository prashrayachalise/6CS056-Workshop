@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<!-- Course Name -->
<x-form-input
    name="name"
    label="Name"
    :value="$course->name"
/>

<!-- Course Description -->
<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<!-- Course Duration -->
<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course->duration"
/>

<!-- Course Fee -->
<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee"
/>

<!-- Difficulty Dropdown -->
<div class="mb-5 w-full">
    <label
        for="difficulty"
        class="mb-2 block text-sm font-semibold text-gray-700"
    >
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)
            >
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-1.5 text-sm text-red-600" role="alert">
            {{ $message }}
        </p>
    @enderror
</div>

<!-- Active Status -->
<div class="mb-5 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
    <input type="hidden" name="is_active" value="0">

    <label
        for="is_active"
        class="flex cursor-pointer items-center gap-3 text-sm font-medium text-gray-700"
    >
        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
            class="h-4 w-4 cursor-pointer rounded border-gray-300 accent-blue-600"
        >

        <span>Active Course</span>
    </label>
</div>
