<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Barang
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-800 p-6 rounded-lg shadow-md text-gray-200">
            <h3 class="text-2xl font-bold mb-4">{{ $barang->nama_barang }}</h3>
            <p class="mb-2"><strong>Stok:</strong> {{ $barang->stok }}</p>
            <p class="mb-2"><strong>Kategori:</strong> {{ $barang->kategori ?? '-' }}</p>
            <p class="mb-2"><strong>Status:</strong> {{ $barang->status ?? '-' }}</p>

            <div class="mt-4">
                <strong>Gambar:</strong><br>
                @if($barang->gambar)
                    <img src="{{ asset('storage/'.$barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="h-48 w-48 object-cover rounded">
                @else
                    <span class="text-gray-400">Belum ada gambar</span>
                @endif
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="bg-gray-600 px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>
