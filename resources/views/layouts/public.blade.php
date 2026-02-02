<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket CateringKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 border-r border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800">
                <!-- Logo -->
<div class="flex items-center justify-center h-16 px-4 border-b border-gray-200 dark:border-gray-700">
    <div class="flex items-center">
        <svg class="w-8 h-8 text-primary-600"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             viewBox="0 0 24 24"
             xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M8 3v7a2 2 0 01-2 2H5v9
                     M16 3v7a2 2 0 002 2h1v9
                     M12 3v18" />
        </svg>

        <span class="ml-2 text-xl font-bold text-gray-800 dark:text-white">
            CateringPack
        </span>
    </div>
</div>


                <!-- Navigation -->
                <div class="flex flex-col flex-grow px-4 py-4 overflow-y-auto">
                    <nav class="flex-1 space-y-2">
                        <a href="{{ route('reservasi.index') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 group">
                            <i class="fas fa-calendar-check mr-3 text-primary-600 dark:text-primary-400"></i>
                            Pesanan
                        </a>

                        <a href="{{ route('paket-wisata.index') }}"
                            class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 group">
                            <i class="fas fa-suitcase mr-3 text-primary-600 dark:text-primary-400"></i>
                            Paket Catering
                        </a>

                        <a href="#"
                            class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 group">
                            <i class="fas fa-users mr-3 text-primary-600 dark:text-primary-400"></i>
                            Customers
                        </a>

                        <a href="#"
                            class="flex items-center px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-700 group">
                            <i class="fas fa-cog mr-3 text-primary-600 dark:text-primary-400"></i>
                            Settings
                        </a>
                    </nav>

                    <!-- User Profile -->
                    <div class="mt-auto mb-4">
                        <div class="flex items-center p-3 rounded-lg bg-gray-100 dark:bg-gray-700">
                            <img class="w-10 h-10 rounded-full"
                                src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff" alt="User">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Admin User</p>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Administrator</p>
                            </div>
                            <button
                                class="ml-auto text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Navigation -->
            <header
                class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                <div class="flex items-center">
                    <!-- Mobile menu button -->
                    <button class="md:hidden text-gray-500 dark:text-gray-400 focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Search bar -->
                    <div class="relative ml-4 md:ml-6">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            class="w-full py-2 pl-10 pr-4 text-sm bg-gray-100 dark:bg-gray-700 border-none rounded-lg focus:ring-2 focus:ring-primary-500 focus:bg-white dark:focus:bg-gray-600"
                            placeholder="Search...">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Dark mode toggle -->
                    <button id="theme-toggle"
                        class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 p-2 rounded-full">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:block"></i>
                    </button>

                    <!-- Notifications -->
                    <button
                        class="relative text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 p-2 rounded-full">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>

                    <!-- User dropdown (mobile) -->
                    <div class="md:hidden">
                        <button class="relative flex items-center focus:outline-none">
                            <img class="w-8 h-8 rounded-full"
                                src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff" alt="User">
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-4 bg-gray-50 dark:bg-gray-900">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Dark mode toggle script -->
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        // Check for saved user preference or use system preference
        if (localStorage.getItem('color-theme') === 'dark' || (!localStorage.getItem('color-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        // Toggle theme
        themeToggle.addEventListener('click', function () {
            html.classList.toggle('dark');
            localStorage.setItem('color-theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>
</body>

</html>