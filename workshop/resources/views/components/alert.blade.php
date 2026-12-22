@props(['type' => 'success'])

@if ($slot->isNotEmpty())
    <div
        @class([
            'rounded-lg border px-4 py-3 mb-4 text-sm font-medium',
            'bg-green-100 text-green-800 border-green-200' => $type === 'success',
            'bg-red-100 text-red-800 border-red-200' => $type === 'danger' || $type === 'error',
            'bg-yellow-100 text-yellow-800 border-yellow-200' => $type === 'warning',
            'bg-blue-100 text-blue-800 border-blue-200' => $type === 'info',
        ])
        role="alert"
    >
        {{ $slot }}
    </div>
@endif
