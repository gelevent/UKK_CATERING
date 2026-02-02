@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">{{ $paketWisatum->nama_paket }}</h2>
            <div>
                <a href="{{ route('paket-wisata.edit', $paketWisatum->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded mr-2">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('paket-wisata.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Deskripsi</h3>
                    <p class="text-gray-700">{{ $paketWisatum->deskripsi }}</p>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Isi Menu</h3>
                    <p class="text-gray-700 whitespace-pre-line">{{ $paketWisatum->fasilitas }}</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Harga</h3>
                    <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($paketWisatum->harga_per_pack, 0, ',', '.') }}</p>
                </div>
            </div>
            
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Foto</h3>
                <div class="space-y-4">
                    @for ($i = 1; $i <= 5; $i++)
                        @php $field = 'foto'.$i; @endphp
                        @if ($paketWisatum->$field)
                            <div class="border rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/'.$paketWisatum->$field) }}" alt="Foto {{ $i }}" class="w-full h-48 object-cover">
                            </div>
                        @endif
                    @endfor
                </div>
            </div>
        </div>
    </div>
@endsection