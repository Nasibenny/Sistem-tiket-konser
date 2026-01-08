<!-- resources/views/layouts/navigation.blade.php -->

<nav class="bg-gray-800 text-white w-64 h-screen p-5 fixed top-0 left-0">
    <!-- Logo -->
    <x-application-logo class="h-9 w-auto fill-current text-gray-200 mb-6" />

    <!-- Navigation Links -->
    <ul class="space-y-4">
        <li>
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">{{ __('Dashboard') }}</x-nav-link>
        </li>

        @auth
            @if(auth()->user()->role === 'admin')
                <li>
                    <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.index')">
                        {{ __('Admin Events') }}
                    </x-nav-link>
                </li>
            @endif
        @endauth
    </ul>
</nav>

<!-- Main Content Area -->
