@if (session('success') || session('info') || session('error'))
    <div class="mx-auto mb-4 mt-4 max-w-7xl space-y-2 px-4 sm:px-6 lg:px-8 {{ request()->routeIs('admin.*') ? '!mt-0 !max-w-none !px-0' : '' }}">
        @if (session('success'))
            <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="rounded-md bg-blue-50 p-4 text-sm text-blue-800">{{ session('info') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
        @endif
    </div>
@endif
