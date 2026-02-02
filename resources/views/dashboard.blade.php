<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("Selamat Datang Kembali!") }}
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">Pesanan Anda</h3>

                    @if ($reservasi->count())
                        <div class="space-y-4 grid grid-cols-3 gap-4">
                            @foreach ($reservasi as $item)
                                <div
                                    class="p-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                    <h4 class="text-md font-bold text-orange-600 dark:text-orange-400">
                                        {{ $item->paketWisata->nama_paket ?? 'Paket tidak ditemukan' }}
                                    </h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Tanggal Pesanan: {{ $item->tgl_reservasi_wisata->format('d M Y') }}
                                    </p>
                                    <p class="text-sm">Jumlah: {{ $item->jumlah_peserta }}</p>
                                    <p class="text-sm">Total Bayar: Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</p>
                                    <p class="text-sm">
                                        Status: <span
                                            class="font-semibold {{ $item->status_reservasi_wisata === 'pending' ? 'text-yellow-500' : 'text-green-500' }}">
                                            {{ ucfirst($item->status_reservasi_wisata) }}
                                        </span>
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada Pesanan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>