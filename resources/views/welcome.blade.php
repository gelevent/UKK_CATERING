<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paket Catering | Pilih Paket Terbaik</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg,
                    rgba(249, 115, 22, 0.12) 0%,
                    rgba(255, 237, 213, 0.6) 100%);
        }

        .dark .gradient-bg {
            background: linear-gradient(135deg,
                    rgba(249, 115, 22, 0.08) 0%,
                    rgba(124, 45, 18, 0.25) 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .dark .card-hover:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="antialiased bg-gray-50 dark:bg-gray-900 min-h-full">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <svg class="w-8 h-8 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v7a2 2 0 01-2 2H5v9
                     M16 3v7a2 2 0 002 2h1v9
                     M12 3v18" />
                        </svg>

                        <span class="ml-2 text-xl font-bold text-gray-800 dark:text-white">
                            CateringKu
                        </span>
                    </a>
                </div>

                <div class="flex items-center">
                    @if (Route::has('login'))
                        <div class="sm:flex sm:items-center sm:ml-6">
                            @auth
                                <a href="{{ url('/dashboard') }}"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                        class="ml-4 px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">Register</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                    <button id="theme-toggle" type="button"
                        class="ml-4 p-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                fill-rule="evenodd" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="gradient-bg">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-5xl lg:text-6xl">
                Temukan Layanan Catering Terbaik untuk Acara Anda
            </h1>
            <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600 dark:text-gray-300">
                Nikmati hidangan berkualitas dengan layanan catering profesional. Solusi praktis untuk setiap momen
                spesial Anda.
            </p>
            <div class="mt-10 flex justify-center">
                <div class="inline-flex rounded-md shadow">
                    <a href="#paket-wisata"
                        class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition">
                        Lihat Paket Catering
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Paket Wisata Section -->
    <div id="paket-wisata" class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">
                Paket Catering Pilihan
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-600 dark:text-gray-300 mx-auto">
                Beragam paket catering dengan menu lezat dan harga fleksibel, dirancang untuk memenuhi kebutuhan acara
                Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($paketWisata as $paket)
                <div
                    class="card-hover bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        @if($paket->foto1)
                            <img class="w-full h-full object-cover" src="{{ $paket->foto1 }}" alt="{{ $paket->nama_paket }}">
                        @else
                            <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $paket->nama_paket }}</h3>
                                <p class="mt-1 text-primary-600 dark:text-primary-400 font-medium">
                                    Rp {{ number_format($paket->harga_per_pack, 0, ',', '.') }} / pack
                                </p>
                            </div>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                                Populer
                            </span>
                        </div>

                        <p class="mt-3 text-gray-600 dark:text-gray-300 line-clamp-2">
                            {{ $paket->deskripsi }}
                        </p>

                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Isi Menu:</h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                                {{ $paket->fasilitas }}
                            </p>
                        </div>

                        <div class="mt-6 flex justify-between items-center">
                            @auth
                                <a href="{{ route('reservasi.create', $paket->id) }}"
                                    class="text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300 text-sm font-medium transition">
                                    Pesan Sekarang →
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Testimonial Section -->
    <div class="bg-primary-50 dark:bg-gray-800 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-primary-600 dark:text-primary-400 font-semibold tracking-wide uppercase">
                    Testimonial</h2>
                <p
                    class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Apa kata mereka?
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full"
                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">Sarah Johnson</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">LO</div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-600 dark:text-gray-300">
                            “Pengalaman yang sangat memuaskan! Makanan yang disajikan lezat dan tertata rapi.
                            Pelayanannya profesional dan tepat waktu.”
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full"
                                src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">Michael Chen</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Ibu Rumah Tangga</div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-600 dark:text-gray-300">
                            “Paket catering yang saya pilih benar-benar sesuai harapan. Menu variatif, rasa konsisten,
                            dan tamu-tamu kami sangat puas.”
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full"
                                src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">David Wilson</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Travel Blogger</div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-gray-600 dark:text-gray-300">
                            “Layanan catering ini sangat membantu acara kami. Mulai dari pemesanan hingga pengantaran
                            berjalan lancar dan tanpa kendala.”
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                <span class="block">Siap menyukseskan acara Anda?</span>
                <span class="block text-primary-600 dark:text-primary-400">Pesan paket catering Anda hari ini dan
                    nikmati layanan profesional kami.</span>
            </h2>
            <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
                <div class="inline-flex rounded-md shadow">
                    <a href="#"
                        class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition">
                        Hubungi Kami
                    </a>
                </div>
                <div class="ml-3 inline-flex rounded-md shadow">
                    <a href="#paket-wisata"
                        class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 dark:text-primary-400 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                        Lihat Paket Lainnya
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <footer class="bg-gray-800 dark:bg-gray-900 text-gray-400">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                <!-- Perusahaan -->
                <div>
                    <h3 class="text-sm font-semibold tracking-wider uppercase">Perusahaan</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                <!-- Dukungan -->
                <div>
                    <h3 class="text-sm font-semibold tracking-wider uppercase">Dukungan</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="hover:text-white transition">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-white transition">Keamanan</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <!-- Paket Catering -->
                <div>
                    <h3 class="text-sm font-semibold tracking-wider uppercase">Paket Catering</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="hover:text-white transition">Pernikahan</a></li>
                        <li><a href="#" class="hover:text-white transition">Acara Kantor</a></li>
                        <li><a href="#" class="hover:text-white transition">Ulang Tahun</a></li>
                        <li><a href="#" class="hover:text-white transition">Hajatan & Keluarga</a></li>
                    </ul>
                </div>


                <!-- Copyright -->
                <div class="mt-12 border-t border-gray-700 pt-8 text-center text-sm">
                    <p>&copy; 2026 CateringKu. All rights reserved.</p>
                </div>
            </div>
    </footer>
</body>

</html>