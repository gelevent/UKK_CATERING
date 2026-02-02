@extends('layouts.public')

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100">Edit Pesanan</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservasi.update', $reservasi->id) }}" method="POST" enctype="multipart/form-data"
        class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Pelanggan hanya ditampilkan -->
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Pelanggan</label>
            <input type="text" value="{{ $reservasi->pelanggan->nama_lengkap ?? 'Tidak diketahui' }}" disabled
                class="w-full p-2 border rounded bg-gray-100 dark:bg-gray-800 dark:text-white cursor-not-allowed">
        </div>

        <!-- Pilih Paket -->
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Paket Catering</label>
            <input type="text" value="{{ $reservasi->paketWisata->nama_paket ?? 'Tidak diketahui' }}" disabled
                class="w-full p-2 border rounded bg-gray-100 dark:bg-gray-800 dark:text-white cursor-not-allowed">
        </div>

        <!-- Tanggal Reservasi -->
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Pesanan</label>
            <input type="date" name="tgl_reservasi_wisata" value="{{ $reservasi->tgl_reservasi_wisata->format('Y-m-d') }}"
                class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white" disabled>
        </div>  

        <!-- Status -->
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
            <select name="status_reservasi_wisata" class="w-full p-2 border rounded dark:bg-gray-800 dark:text-white">
                <option value="pending" {{ $reservasi->status_reservasi_wisata == 'pending' ? 'selected' : '' }}>Pending
                </option>
                <option value="confirmed" {{ $reservasi->status_reservasi_wisata == 'confirmed' ? 'selected' : '' }}>confirmed
                </option>
                <option value="completed" {{ $reservasi->status_reservasi_wisata == 'completed' ? 'selected' : '' }}>completed
                </option>
                <option value="cancelled" {{ $reservasi->status_reservasi_wisata == 'cancelled' ? 'selected' : '' }}>cancelled
                </option>
            </select>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Simpan Perubahan
        </button>
    </form>
@endsection