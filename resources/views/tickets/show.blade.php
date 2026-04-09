<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Tiket') }} #{{ $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-700">Judul Keluhan</h3>
                        <p class="text-gray-600">{{ $ticket->judul_keluhan }}</p>

                        <h3 class="text-lg font-bold text-gray-700 mt-4">Pelapor</h3>
                        <p class="text-gray-600">{{ $ticket->user->name }} ({{ $ticket->lokasi_ruangan }})</p>

                        <h3 class="text-lg font-bold text-gray-700 mt-4">Prioritas</h3>
                        <span class="px-2 py-1 rounded text-xs font-bold 
                            {{ $ticket->prioritas == 'darurat' ? 'bg-red-200 text-red-800' : ($ticket->prioritas == 'penting' ? 'bg-yellow-200 text-yellow-800' : 'bg-green-200 text-green-800') }}">
                            {{ ucfirst($ticket->prioritas) }}
                        </span>

                        <h3 class="text-lg font-bold text-gray-700 mt-4">Tanggal Lapor</h3>
                        <p class="text-gray-600">{{ $ticket->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700">Deskripsi Masalah</h3>
                        <div class="bg-gray-50 p-4 rounded border border-gray-200 text-gray-600">
                            {{ $ticket->deskripsi }}
                        </div>

                        @if($ticket->foto_bukti)
                        <h3 class="text-lg font-bold text-gray-700 mt-4">Bukti Foto</h3>
                        <img src="{{ asset('storage/' . $ticket->foto_bukti) }}" alt="Bukti" class="mt-2 rounded shadow-lg max-h-48">
                        @endif
                    </div>
                </div>

                <hr class="my-6">

                @if(auth()->user()->role == 'teknisi')
                <div class="bg-blue-50 p-6 rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-800 mb-4">Update Status (Area Teknisi)</h3>
                    
                    <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Status Pengerjaan</label>
                            <select name="status" class="w-full border-gray-300 rounded shadow-sm focus:ring focus:ring-blue-200">
                                <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="diproses" {{ $ticket->status == 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai (Solved)</option>
                                <option value="ditolak" {{ $ticket->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Catatan Teknisi</label>
                            <textarea name="catatan_teknisi" rows="3" class="w-full border-gray-300 rounded shadow-sm" placeholder="Contoh: Kabel LAN sudah diganti baru.">{{ $ticket->catatan_teknisi }}</textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
                @else
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Respon Teknisi</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Status Terkini</p>
                            <span class="font-bold text-lg {{ $ticket->status == 'selesai' ? 'text-green-600' : 'text-blue-600' }}">
                                {{ ucfirst($ticket->status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Catatan Solusi</p>
                            <p class="text-gray-800 font-medium">
                                {{ $ticket->catatan_teknisi ?? '- Belum ada catatan -' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 underline">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>