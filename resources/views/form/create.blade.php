<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-900 text-gray-200 min-h-screen flex items-center justify-center">

<div class="bg-gray-800 p-6 rounded-lg shadow-md w-full max-w-lg">
    <h2 class="text-xl font-bold text-blue-400 mb-4">Form Pinjam Barang</h2>

    @if($errors->any())
        <div class="bg-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('form.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="hidden" name="barang_id" value="{{ $barang->id }}">

        <div>
            <label class="block mb-1">Nama Barang</label>
            <input type="text" value="{{ $barang->nama_barang }}" disabled
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
        </div>

        <div>
            <label class="block mb-1">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
        </div>

        <div>
            <label class="block mb-1">Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" max="{{ $barang->stok }}" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
            <small class="text-gray-400">Stok tersedia: {{ $barang->stok }}</small>
        </div>

        <div>
            <label class="block mb-1">Pilih Lab</label>
<select name="lab[]" id="lab" multiple="multiple" 
        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
    @foreach(range(1,6) as $i)
        <option value="{{ $i }}">Lab {{ $i }}</option>
    @endforeach
</select>

        </div>

        <div>
            <label class="block mb-1">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
        </div>

        <div>
            <label class="block mb-1">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-gray-200">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ url('/') }}" class="bg-gray-600 px-4 py-2 rounded hover:bg-gray-500">Batal</a>
            <button type="submit" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-700">Pinjam</button>
        </div>
    </form>
</div>

<!-- Include jQuery & Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#lab').select2({
            placeholder: "Pilih lab",
        });
    });
</script>
</body>
</html>
