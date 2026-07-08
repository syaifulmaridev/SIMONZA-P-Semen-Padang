<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotAdminController extends Controller
{
    public function send(Request $request)
    {
        $n8nWebhook = 'https://unarmored-glaring-ripple.ngrok-free.dev/webhook-test/chtbot';

        try {

            $response = Http::post($n8nWebhook, [
                'chatInput' => $request->message
            ]);

            // Kalau n8n mengembalikan JSON
            if ($response->successful()) {

                return response()->json(
                    $response->json()
                );
            }

            return response()->json([
                'reply' => 'Gagal menghubungi chatbot.'
            ], 500);

        } catch (\Exception $e) {

            return response()->json([
                'reply' => $e->getMessage()
            ], 500);

        }
    }
}