<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $message = strtolower($request->message);

        $user = Auth::user();

        // ================= STATUS =================
        if (str_contains($message, 'status')) {

            return response()->json([
                'reply' => "Status pembinaan Anda aktif 😊"
            ]);
        }

        // ================= PEMBIMBING =================
        if (str_contains($message, 'pembimbing')) {

            return response()->json([
                'reply' => "Pembimbing Anda adalah Ustadz Ahmad 😊"
            ]);
        }

        // ================= HAFALAN =================
        if (
            str_contains($message, 'hafalan') ||
            str_contains($message, 'setoran')
        ) {

            return response()->json([
                'reply' => "Total hafalan Anda saat ini 2 setoran 😊"
            ]);
        }

        // ================= JADWAL =================
        if (str_contains($message, 'jadwal')) {

            return response()->json([
                'reply' => "Jadwal pembinaan Senin–Jumat pukul 08.00–15.00 WIB 😊"
            ]);
        }

        // ================= GEMINI AI =================
        try {

            $apiKey = env('GEMINI_API_KEY');

            $response = Http::post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    "contents" => [
                        [
                            "parts" => [
                                [
                                    "text" => "
                                    Kamu adalah UPZ Assistant.

                                    Kamu membantu mahasiswa mengenai:
                                    - pembinaan
                                    - hafalan
                                    - motivasi islami
                                    - jadwal
                                    - setoran

                                    Jawab dengan singkat, ramah, dan jelas.

                                    Pertanyaan user:
                                    {$message}
                                    "
                                ]
                            ]
                        ]
                    ]
                ]
            );

            $reply =
                $response['candidates'][0]['content']['parts'][0]['text']
                ?? 'Maaf saya tidak mengerti 😢';

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'reply' => 'AI sedang gangguan 😢'
            ], 500);
        }
    }
}