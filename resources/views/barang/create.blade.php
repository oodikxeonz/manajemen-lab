<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Barang
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-800 p-6 rounded-lg shadow-md">

            @if($errors->any())
                <div class="bg-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block mb-1 text-gray-200">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
                </div>

                <div>
                    <label class="block mb-1 text-gray-200">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" required
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
                </div>

                <div>
                    <label class="block mb-1 text-gray-200">Kategori (opsional)</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
                </div>

                <div>
                    <label class="block mb-1 text-gray-200">Status (opsional)</label>
                    <select name="status" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
                        <option value="" disabled>Pilih status</option>
                        <option value="baik" {{ old('status', $barang->status) == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak" {{ old('status', $barang->status) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-200">Pilih Lab:</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(range(1,6) as $i)
                            <label class="flex items-center gap-1 bg-gray-700 px-3 py-2 rounded cursor-pointer">
                                <input type="checkbox" name="lab[]" value="{{ $i }}"
                                       {{ in_array($i, json_decode($barang->lab ?? '[]', true)) ? 'checked' : '' }}>
                                Lab {{ $i }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label>Gambar (opsional)</label>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('dashboard') }}" class="bg-gray-600 px-4 py-2 rounded hover:bg-gray-500">Batal</a>
                    <button type="submit" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
