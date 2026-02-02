    <nav class="bg-white dark:bg-gray-800 shadow px-4 py-3">
        <div class="flex justify-between items-center max-w-7xl mx-auto">
            <a href="/" class="flex items-center text-xl font-bold text-primary-600 dark:text-primary-400">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" d="M3.055 11H5a2 2 0 012 2..." />
                </svg>
                CateringKu
            </a>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm hover:text-primary-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm hover:text-primary-600">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 text-sm hover:text-primary-600">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>