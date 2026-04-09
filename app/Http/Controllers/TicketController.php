<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    // 1. Tampilin Form Buat Tiket
    public function create()
    {
        return view('tickets.create');
    }

    // 2. Proses Simpan Data ke Database
    public function store(Request $request)
    {
        // Validasi dulu biar gak kosong
        $request->validate([
            'judul_keluhan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi_ruangan' => 'required|string',
            'prioritas' => 'required|in:biasa,penting,darurat',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        // Simpan Data
        $ticket = new Ticket();
        $ticket->user_id = Auth::id(); // Otomatis ambil ID user yang login
        $ticket->judul_keluhan = $request->judul_keluhan;
        $ticket->deskripsi = $request->deskripsi;
        $ticket->lokasi_ruangan = $request->lokasi_ruangan;
        $ticket->prioritas = $request->prioritas;
        $ticket->status = 'pending'; // Default status

        // Kalau ada upload foto (Opsional)
        if ($request->hasFile('foto_bukti')) {
            $path = $request->file('foto_bukti')->store('bukti_tiket', 'public');
            $ticket->foto_bukti = $path;
        }

        $ticket->save();

        // Balikin ke Dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Tiket berhasil dibuat! Admin akan segera cek.');
    }

    // 3. Menampilkan Detail Tiket
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    // 4. Update Status & Catatan (Khusus Teknisi)
    public function update(Request $request, Ticket $ticket)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'catatan_teknisi' => 'nullable|string',
        ]);

        // Update data
        $ticket->update([
            'status' => $request->status,
            'catatan_teknisi' => $request->catatan_teknisi,
            'teknisi_id' => Auth::id(), // Simpan ID teknisi yang ngerjain
        ]);

        return redirect()->route('dashboard')->with('success', 'Status tiket berhasil diperbarui!');
    }
}