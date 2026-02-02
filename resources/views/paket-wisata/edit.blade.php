@extends('layouts.public')

@section('content')
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-6 text-gray-900 dark:text-white">Edit Paket Wisata</h2>
        
        <form action="{{ route('paket-wisata.update', $paketWisatum->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label for="nama_paket" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Paket</label>
                    <input type="text" name="nama_paket" id="nama_paket" value="{{ old('nama_paket', $paketWisatum->nama_paket) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                </div>
                
                <div class="col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>{{ old('deskripsi', $paketWisatum->deskripsi) }}</textarea>
                </div>
                
                <div class="col-span-2">
                    <label for="fasilitas" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Isi Menu</label>
                    <textarea name="fasilitas" id="fasilitas" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>{{ old('fasilitas', $paketWisatum->fasilitas) }}</textarea>
                </div>
                
                <div>
                    <label for="harga_per_pack" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga per Pack</label>
                    <input type="number" name="harga_per_pack" id="harga_per_pack" value="{{ old('harga_per_pack', $paketWisatum->harga_per_pack) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                </div>
                
                @for ($i = 1; $i <= 5; $i++)
                @php $field = 'foto'.$i; @endphp
                <div>
                    <label for="{{ $field }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto {{ $i }} URL</label>
                    @if ($paketWisatum->$field)
                        <div class="mb-2">
                            <img src="{{ $paketWisatum->$field }}" alt="Foto {{ $i }}" class="h-24 w-auto rounded-md">
                        </div>
                    @endif
                    <input type="url" name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $paketWisatum->$field) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="https://example.com/image.jpg">
                </div>
                @endfor
            </div>
            
            <div class="mt-8 flex justify-end">
                <a href="{{ route('paket-wisata.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white px-4 py-2 rounded mr-2">Batal</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection