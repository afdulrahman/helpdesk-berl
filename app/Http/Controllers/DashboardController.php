<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Tentukan Scope Data (Teknisi liat semua, Karyawan liat punya sendiri)
        if ($user->role == 'teknisi') {
            $query = Ticket::query();
        } else {
            $query = Ticket::where('user_id', $user->id);
        }

        // 2. Ambil Data Tiket (Terbaru di atas)
        $tickets = $query->latest()->get();

        // 3. Hitung Statistik (Pake clone biar query dasar gak berubah)
        $stats = [
            'total' => $query->clone()->count(),
            'pending' => $query->clone()->where('status', 'pending')->count(),
            'proses' => $query->clone()->where('status', 'diproses')->count(),
            'selesai' => $query->clone()->where('status', 'selesai')->count(),
        ];

        return view('dashboard', compact('tickets', 'stats'));
    }
}