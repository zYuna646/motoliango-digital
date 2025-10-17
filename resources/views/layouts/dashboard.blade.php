<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Motoliango') }} - Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'tickle-me-pink': '#FF7B9C',
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 flex">
        <!-- Mobile sidebar backdrop -->
        <div 
            x-show="sidebarOpen" 
            x-transition:enter="transition-opacity ease-linear duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            x-transition:leave="transition-opacity ease-linear duration-300" 
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0" 
            class="fixed inset-0 z-20 bg-gray-600 bg-opacity-75 lg:hidden"
            @click="sidebarOpen = false"
        ></div>
        
        <!-- Sidebar -->
        <div 
            x-cloak
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'w-64': true}"
            class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col"
        >
            <div class="flex items-center justify-between px-4 py-6 border-b">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-tickle-me-pink">Motoliango</span>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Menu -->
            <nav class="mt-5 px-2 flex-grow overflow-y-auto" id="admin-menu">
                <!-- Menu items will be loaded from JSON -->
                <div class="py-4 text-center text-gray-500">
                    <svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-2">Loading menu...</p>
                </div>
            </nav>
            
            <!-- User Profile -->
            <div class="border-t border-gray-200 mt-auto">
                <div class="px-4 py-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full bg-tickle-me-pink flex items-center justify-center text-white font-bold">
                                {{ auth()->user() ? substr(auth()->user()->name, 0, 1) : 'U' }}
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user() ? auth()->user()->name : 'User' }}</p>
                            <p class="text-xs font-medium text-gray-500">{{ auth()->user() ? auth()->user()->email : 'user@example.com' }}</p>
                        </div>
                        <div class="ml-auto">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-gray-500 hover:text-tickle-me-pink">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Navigation -->
            <div class="sticky top-0 z-10 flex h-16 bg-white border-b border-gray-200">
                <button @click="sidebarOpen = true" class="px-4 text-gray-500 focus:outline-none focus:bg-gray-100 focus:text-gray-600 lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div class="flex justify-between flex-1 px-4">
                    <div class="flex flex-1">
                        <h1 class="text-2xl font-semibold text-gray-900 my-auto">@yield('title', 'Dashboard')</h1>
                    </div>
                    <div class="ml-4 flex items-center md:ml-6">
                        <!-- Notifications -->
                        <button class="p-1 text-gray-400 rounded-full hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink">
                            <span class="sr-only">View notifications</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Menu Loading Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/admin/menu')
                .then(response => response.json())
                .then(data => {
                    const menuContainer = document.getElementById('admin-menu');
                    menuContainer.innerHTML = '';
                    
                    data.forEach(item => {
                        const menuItem = createMenuItem(item);
                        menuContainer.appendChild(menuItem);
                    });
                })
                .catch(error => {
                    console.error('Error loading menu:', error);
                    document.getElementById('admin-menu').innerHTML = '<div class="text-red-500 p-4">Failed to load menu</div>';
                });
        });

        function createMenuItem(item) {
            const menuItem = document.createElement('div');
            menuItem.className = 'py-2';
            
            // Check if current URL matches this menu item
            const currentPath = window.location.pathname;
            const isActive = currentPath === item.url || 
                            (item.submenu && item.submenu.some(subitem => currentPath === subitem.url));
            
            if (item.submenu && item.submenu.length > 0) {
                // Check if any submenu item is active
                const hasActiveChild = item.submenu.some(subitem => currentPath === subitem.url);
                
                // Create dropdown menu
                menuItem.innerHTML = `
                    <div x-data="{ open: ${hasActiveChild ? 'true' : 'false'} }" class="relative">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-2 py-2 text-sm font-medium rounded-md group transition-colors duration-150 ease-in-out
                            ${isActive || hasActiveChild 
                                ? 'bg-tickle-me-pink bg-opacity-10 text-tickle-me-pink' 
                                : 'text-gray-700 hover:bg-gray-100 hover:text-tickle-me-pink'}">
                            <div class="flex items-center">
                                ${item.icon}
                                <span class="ml-3">${item.label}</span>
                            </div>
                            <svg class="w-4 h-4 transform transition-transform duration-150" :class="{'rotate-90': open, 'rotate-0': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             class="mt-1 pl-4 space-y-1">
                            ${item.submenu.map(subitem => {
                                const isSubActive = currentPath === subitem.url;
                                return `
                                <a href="${subitem.url}" class="flex items-center justify-between px-2 py-2 text-sm font-medium rounded-md transition-colors duration-150 ease-in-out
                                    ${isSubActive 
                                        ? 'bg-tickle-me-pink bg-opacity-10 text-tickle-me-pink' 
                                        : 'text-gray-700 hover:bg-gray-100 hover:text-tickle-me-pink'}">
                                    <div class="flex items-center">
                                        ${subitem.icon}
                                        <span class="ml-3">${subitem.label}</span>
                                    </div>
                                    ${isSubActive ? '<span class="w-1 h-5 bg-tickle-me-pink rounded-full"></span>' : ''}
                                </a>
                            `}).join('')}
                        </div>
                    </div>
                `;
            } else {
                // Create regular menu item
                menuItem.innerHTML = `
                    <a href="${item.url}" class="flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-150 ease-in-out
                        ${isActive 
                            ? 'bg-tickle-me-pink bg-opacity-10 text-tickle-me-pink' 
                            : 'text-gray-700 hover:bg-gray-100 hover:text-tickle-me-pink'}">
                        ${item.icon}
                        <span class="ml-3 flex-1">${item.label}</span>
                        ${isActive ? '<span class="ml-auto w-1 h-5 bg-tickle-me-pink rounded-full"></span>' : ''}
                    </a>
                `;
            }
            
            return menuItem;
        }
    </script>
</body>
</html>