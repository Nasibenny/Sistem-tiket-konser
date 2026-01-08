<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        @include('layouts.navigation')

        <!-- Main Content Area (Flex-1 for remaining space) -->
        <div class="flex-1 flex flex-col min-h-screen">
            <!-- Page Heading -->

                <header class="bg-white dark:bg-gray-800 h-20 w-full shadow justify-end flex">
                    <div class="ml-60 py-6 px-4 sm:px-6 lg:px-8">
                    <!-- Settings Dropdown (User Menu) --> 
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
                    </div>
                </header>
            


            <!-- Page Content -->
            <div class="bg-red-100 p-6 flex-1">
                <div class="text-gray-900 ml-60">     
                    @yield('content')
                </div>
            </div>
        </div>

    </div>
</body>
</html>
