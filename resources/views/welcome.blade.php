<!DOCTYPE html> 
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-200 min-h-screen p-6">

    {{-- Navigasi --}}
    <nav class="flex justify-between items-center mb-6">
        <span class="text-lg font-bold text-white">Daftar Barang</span>
        <div class="flex gap-2">
            @if(Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Login</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar Barang --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($barang as $b)
            <div class="bg-gray-800 p-4 rounded shadow flex flex-col">
                
                {{-- Gambar Barang --}}
                @if($b->gambar)
                    <img src="{{ asset('storage/'.$b->gambar) }}" 
                         alt="{{ $b->nama_barang }}" 
                         class="w-full h-40 object-cover rounded mb-2">
                @else
                    <div class="w-full h-40 bg-gray-700 flex items-center justify-center text-gray-400 rounded mb-2">
                        Tidak ada gambar
                    </div>
                @endif

                <h3 class="font-bold text-white mb-1">{{ $b->nama_barang }}</h3>
                <p class="text-gray-400 mb-2">Stok: {{ $b->stok }}</p>

                @if($b->stok > 0)
                    <a href="{{ route('form.create', $b->id) }}" 
                       class="mt-auto bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-center">
                        Mau pinjam? Isi form
                    </a>
                @else
                    <button disabled class="mt-auto bg-red-600 text-white px-3 py-2 rounded cursor-not-allowed">
                        Stok kosong
                    </button>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $barang->links() }}
    </div>

</body>
</html>
