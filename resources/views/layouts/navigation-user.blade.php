<!-- resources/views/layouts/navigation.blade.php -->

<nav class="bg-gray-800 text-white p-5 flex flex-row justify-between h-20 w-full ">
    <!-- Logo -->
    <x-application-logo class="h-9 w-auto fill-current text-gray-200 mb-6" />

    <!-- Navigation Links -->
    <ul class="gap-10  flex flex-row  ml-5">
        <li>
            <x-nav-link :href="route('user.dashboard')" :active="request()->routeIs('user.dashboard')">{{ __('Dashboard') }}</x-nav-link>
        </li>
        <li>
            <x-nav-link :href="route('user.orders.index')" :active="request()->routeIs('user.orders.index')">{{ __('Orders') }}</x-nav-link>
        </li>

        </li>

        <li>
            <x-dropdown align="right" width="48"> 
                            <x-slot name="trigger"> 
                                <button class="inline-flex items-center px-4 text-sm font-medium text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 rounded-md hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div> 
                                    <div class="ml-2"> 
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"> 
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /> </svg> 
                                        </div> 
                                    </button> 
                                </x-slot> 
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}"> 
                                        @csrf 
                                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();"> {{ __('Log Out') }} </x-dropdown-link> 
                                    </form> 
                                </x-slot> 
                            </x-dropdown>
        </li>
    </ul>
</nav>

<!-- Main Content Area -->
