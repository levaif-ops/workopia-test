@props(['type', 'message', 'timeout' => 5000])

@if(session()->has($type))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $timeout }})" x-show="show" class="mb-4 p-4 text-sm text-white rounded {{ $type === 'success' ? 'bg-green-500' : 'bg-red-500' }}">
        {{ session($type) }}
        {{ $message }}
    </div>
@endif