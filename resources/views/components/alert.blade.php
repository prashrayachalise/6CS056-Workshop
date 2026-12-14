@props(['type' => 'success'])

@if(session($type))
    <div
        role="{{ $type === 'error' ? 'alert' : 'status' }}"
        @class([
            'mb-5 rounded-lg border px-4 py-3 text-sm font-medium',
            'border-green-200 bg-green-50 text-green-800' => $type === 'success',
            'border-red-200 bg-red-50 text-red-800' => $type === 'error',
            'border-blue-200 bg-blue-50 text-blue-800' => !in_array($type, ['success', 'error'], true),
        ])
    >
        {{ session($type) }}
    </div>
@endif
