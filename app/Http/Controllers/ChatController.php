<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        try {

            $message = trim($request->input('message'));

            if (!$message) {
                return response()->json([
                    'reply' => 'Bạn chưa nhập câu hỏi'
                ]);
            }

            $apiKey = env('GEMINI_API_KEY');

            if (!$apiKey) {
                return response()->json([
                    'reply' => 'Thiếu GEMINI_API_KEY trong file .env'
                ]);
            }

            $payload = [
                "contents" => [
                    [
                        "parts" => [
                            [
                                "text" => $message
                            ]
                        ]
                    ]
                ]
            ];

            // MODEL MỚI
            $url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent?key={$apiKey}";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout(30)
            ->post($url, $payload);

            // Nếu API lỗi
            if ($response->failed()) {

                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body'   => $response->body()
                ]);

                return response()->json([
                    'reply' => 'Gemini API lỗi: ' . $response->body()
                ]);
            }

            $data = $response->json();

            // Kiểm tra tồn tại
            if (
                !isset($data['candidates'][0]['content']['parts'][0]['text'])
            ) {

                Log::error('Gemini Invalid Response', [
                    'data' => $data
                ]);

                return response()->json([
                    'reply' => 'Gemini không trả về dữ liệu hợp lệ'
                ]);
            }

            $reply = $data['candidates'][0]['content']['parts'][0]['text'];

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Throwable $e) {

            Log::error('Chat Exception', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'reply' => 'Lỗi server: ' . $e->getMessage()
            ]);
        }
    }
}
