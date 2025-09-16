<x-app-layout>
    <div class="py-6 max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold mb-6 text-blue-400">📋 Daftar Peminjaman</h2>

        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-300">
                <thead class="text-xs uppercase bg-gray-700 text-gray-200">
                    <tr>
                        <th class="px-6 py-3 w-10">No</th>
                        <th class="px-6 py-3 w-48">Nama Barang</th>
                        <th class="px-6 py-3 w-40">Nama Peminjam</th>
                        <th class="px-6 py-3 w-60">Lab</th>
                        <th class="px-6 py-3 w-20">Jumlah</th>
                        <th class="px-6 py-3 w-36">Tanggal Pinjam</th>
                        <th class="px-6 py-3 w-36">Tanggal Kembali</th>
                        <th class="px-6 py-3 w-28">Status</th>
                        <th class="px-6 py-3 w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($form as $index => $pinjam)
                        <tr class="border-b {{ $index % 2 == 0 ? 'bg-gray-800' : 'bg-gray-900' }} hover:bg-gray-700 transition">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">{{ $pinjam->barang->nama_barang ?? 'Barang tidak ditemukan' }}</td>
                            <td class="px-6 py-4">{{ $pinjam->nama_peminjam }}</td>
                            <td class="px-6 py-4 min-w-[180px]">
                                @foreach(json_decode($pinjam->lab, true) as $l)
                                    <span class="inline-block px-3 py-1 bg-blue-600 rounded text-white text-xs mr-1 mb-1">
                                        Lab {{ $l }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4">{{ $pinjam->jumlah }}</td>
                            <td class="px-6 py-4">{{ $pinjam->tanggal_pinjam }}</td>
                            <td class="px-6 py-4">{{ $pinjam->tanggal_kembali }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $pinjam->status === 'approved' ? 'bg-green-600' : ($pinjam->status === 'declined' ? 'bg-red-600' : 'bg-yellow-600 text-black') }}">
                                    {{ ucfirst($pinjam->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex gap-2">
                                @if($pinjam->status === 'pending')
                                    <form action="{{ route('form.approve', $pinjam->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="bg-green-600 px-3 py-1 rounded hover:bg-green-700 text-white text-xs">
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('form.decline', $pinjam->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="bg-red-600 px-3 py-1 rounded hover:bg-red-700 text-white text-xs">
                                            Decline
                                        </button>
                                    </form>
                                @else
                                    <em class="text-gray-400 text-xs">Selesai</em>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-gray-400">Belum ada peminjaman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
