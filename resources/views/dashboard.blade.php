<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- tombol tambah produk --}}
        <a href="{{ route('product.create') }}" 
           class="text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg shadow">
            + Tambah Produk
        </a>

        {{-- tabel produk (striped rows) --}}
        <div class="mt-6 relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Nama Produk</th>
                        <th scope="col" class="px-6 py-3">Kategori</th>
                        <th scope="col" class="px-6 py-3">Stok</th>
                        <th scope="col" class="px-6 py-3">Gambar</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                        <tr class="odd:bg-white even:bg-gray-50 border-b dark:border-gray-700 odd:dark:bg-gray-900 even:dark:bg-gray-800">
                            <td class="px-6 py-4">{{ $i+1 }}</td>
                            <td class="px-6 py-4">{{ $product->nama_produk }}</td>
                            <td class="px-6 py-4">{{ $product->kategori }}</td>
                            <td class="px-6 py-4">{{ $product->stok }}</td>
                            <td class="px-6 py-4">
                                @if($product->gambar)
                                    <img src="{{ asset('storage/'.$product->gambar) }}" class="h-16 rounded" alt="gambar">
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 flex space-x-3">
                                <a href="{{ route('product.edit', $product->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
