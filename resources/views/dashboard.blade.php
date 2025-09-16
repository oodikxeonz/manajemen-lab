<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Barang
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- tombol tambah barang & search --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4">
            <a href="{{ route('barang.create') }}" 
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700">
                + Tambah Barang
            </a>

            <form method="GET" action="{{ route('dashboard') }}" class="flex w-full md:w-auto">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari barang..." 
                       class="w-full md:w-64 px-3 py-2 text-sm border border-gray-300 rounded-l-lg focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" 
                        class="px-4 py-2 text-sm text-white bg-gray-700 rounded-r-lg hover:bg-gray-800">
                    Cari
                </button>
            </form>
        </div>

        {{-- tabel barang --}}
        <div class="mt-6 relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Gambar</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                        <tr class="odd:bg-white even:bg-gray-50 border-b dark:border-gray-700 odd:dark:bg-gray-900 even:dark:bg-gray-800">
                            <td class="px-6 py-4">{{ $barang->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $b->nama_barang }}
                            </td>
                            <td class="px-6 py-4">{{ $b->kategori ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $b->stok }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-lg text-xs font-semibold 
                                    {{ $b->status === 'baik' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($b->status ?? '-') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($b->gambar)
                                    <img src="{{ asset('storage/'.$b->gambar) }}" alt="{{ $b->nama_barang }}" class="h-12 w-12 object-cover rounded">
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex items-center justify-center gap-3">
                                <a href="{{ route('barang.show', $b->id) }}" 
                                   class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                                    Detail
                                </a>
                                <a href="{{ route('barang.edit', $b->id) }}" 
                                   class="font-medium text-yellow-600 dark:text-yellow-500 hover:underline">
                                    Edit
                                </a>
                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="font-medium text-red-600 dark:text-red-500 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                Belum ada barang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $barang->links('pagination::tailwind') }}
        </div>
    </div>
</x-app-layout>
