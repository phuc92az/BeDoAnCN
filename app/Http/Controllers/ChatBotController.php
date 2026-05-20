<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $message = $request->input('message');

        if (!$message) {
            return response()->json([
                'reply' => 'Bạn chưa nhập câu hỏi'
            ]);
        }

        try {
            $apiKey = env('GEMINI_API_KEY');

            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

            $response = Http::post($url, [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $message]
                        ]
                    ]
                ]
            ]);

            $data = $response->json();

            if ($response->failed()) {
                return response()->json([
                    'reply' => 'Gemini API lỗi: ' . $response->body()
                ]);
            }

            $reply = $data['candidates'][0]['content']['parts'][0]['text']
                ?? 'Không có phản hồi';

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Lỗi server: ' . $e->getMessage()
            ]);
        }
    }
}
