<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        if (!$request->has('message') || empty($request->message)) {
            return response()->json(['reply' => 'Vui lòng nhập tin nhắn.']);
        }

        try {
            $apiKey = env('GEMINI_API_KEY'); // Đảm bảo lấy từ .env

            if (!$apiKey) {
                return response()->json(['reply' => 'Lỗi: Thiếu GEMINI_API_KEY trong file .env']);
            }

            // 2. Cấu hình Payload theo chuẩn Google Gemini
            $payload = [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $request->message]
                        ]
                    ]
                ]
            ];

            /**
             * 3. SỬA ĐÚNG ENDPOINT THEO MÃ CURL CỦA BẠN
             * Model: gemini-3-flash-preview
             * Version: v1beta
             */
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key={$apiKey}";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($url, $payload);

            $body = $response->json();

            // 4. Xử lý chi tiết nếu API trả về lỗi
            if (!$response->successful()) {
                Log::error('Gemini API Error', ['status' => $response->status(), 'body' => $body]);

                // Trả về nội dung lỗi cụ thể từ Google để bạn dễ kiểm tra
                $errorMessage = $body['error']['message'] ?? 'Không xác định';
                return response()->json([
                    'reply' => "Google báo lỗi: " . $errorMessage
                ]);
            }

            // 5. Lấy kết quả văn bản và trả về cho Vue 3
            $aiReply = $body['candidates'][0]['content']['parts'][0]['text'] ?? 'AI không phản hồi dữ liệu.';

            return response()->json([
                'status' => 'success',
                'reply'  => $aiReply // Trả về trường 'reply' để khớp với code Vue[cite: 13]
            ]);

        } catch (\Throwable $e) {
            Log::error('ChatController Exception', ['message' => $e->getMessage()]);
            return response()->json([
                'reply' => 'Lỗi hệ thống server: ' . $e->getMessage()
            ], 500);
        }
    }
}
