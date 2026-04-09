<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function sendChat(Request $request)
    {
        // Validasi inputan dari karyawan
        $request->validate([
            'message' => 'required|string'
        ]);

        // Ambil kunci API dari file .env
        $apiKey = env('GEMINI_API_KEY');

        // Link resmi buat manggil Gemini 1.5 Flash (Versi paling ngebut)
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        // Ini dia JURUS CUCI OTAK-nya (System Instructions)
        $payload = [
            "system_instruction" => [
                "parts" => [
                    ["text" => "Kamu adalah Asisten IT Support Helpdesk di PT Mutiara Erly Sejahtera (B-Erl Cosmetic). Tugasmu HANYA membantu karyawan menyelesaikan masalah IT ringan seperti printer macet, internet mati, komputer lambat, atau error aplikasi. Jawab dengan ramah, profesional, solutif, dan singkat. Jika ada pertanyaan di luar urusan IT atau kantor, tolak dengan sopan dan suruh mereka fokus bekerja."]
                ]
            ],
            "contents" => [
                [
                    "parts" => [
                        ["text" => $request->message]
                    ]
                ]
            ]
        ];

        // Ngirim request ke server AI Google
        $response = Http::withoutVerifying()->withHeaders([
            'Content-Type' => 'application/json'
        ])->post($url, $payload);

        // Kalo sukses, balikin jawaban si AI ke web kita
        if ($response->successful()) {
            $reply = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saya sedang tidak bisa berpikir.';
            return response()->json(['reply' => $reply]);
        }

        // Liat pesan error asli dari Google-nya
        // Kalo gagal/error (misal internet putus)
        return response()->json(['reply' => 'Error Asli: ' . $response->body()], 500);
    }
}
