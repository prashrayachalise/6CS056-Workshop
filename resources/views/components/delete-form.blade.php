@props(['action'])

<form
    action="{{ $action }}"
    method="POST"
    class="inline-flex"
    onsubmit="return confirm('Are you sure you want to delete this record?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors duration-200 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2"
    >
        Delete
    </button>
</form>
