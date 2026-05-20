<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use App\Models\Phim;
use App\Models\SuatChieu;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        try {

            // =========================
            // LẤY MESSAGE
            // =========================

            $message = strtolower($request->input('message'));

            if (!$message) {
                return response()->json([
                    'reply' => 'Bạn chưa nhập câu hỏi'
                ]);
            }

            // =========================
            // KEYWORD CHO PHÉP
            // =========================

            $allowedKeywords = [
                'phim',
                'suất chiếu',
                'vé',
                'giá',
                'rạp',
                'ghế',
                'cinema',
                'đặt vé'
            ];

            $isValidQuestion = false;

            foreach ($allowedKeywords as $keyword) {

                if (str_contains($message, $keyword)) {
                    $isValidQuestion = true;
                    break;
                }
            }

            // =========================
            // NGOÀI LUỒNG
            // =========================

            if (!$isValidQuestion) {

                return response()->json([
                    'reply' => 'Tôi chỉ hỗ trợ các câu hỏi liên quan đến MP Cinema.'
                ]);
            }

            // =========================
            // QUERY DATABASE
            // =========================

            $movieData = "";

            // LẤY PHIM
            $phims = Phim::all();

            foreach ($phims as $phim) {

                $movieData .=
                    "Tên phim: {$phim->ten_phim}\n" .
                    "Thể loại: {$phim->the_loai}\n" .
                    "Mô tả: {$phim->mo_ta}\n\n";
            }

            // =========================
            // LẤY SUẤT CHIẾU
            // =========================

            $showtimeData = "";

            $suatChieus = SuatChieu::with('phim')->get();

            foreach ($suatChieus as $suat) {

                $showtimeData .=
                    "Phim: {$suat->phim->ten_phim}\n" .
                    "Ngày chiếu: {$suat->ngay_chieu}\n" .
                    "Giờ bắt đầu: {$suat->gio_bat_dau}\n\n";
            }

            // =========================
            // TẠO PROMPT
            // =========================

            $prompt = "
Bạn là chatbot của MP Cinema.

Chỉ trả lời các câu hỏi liên quan đến:
- phim
- suất chiếu
- vé
- rạp phim

Nếu ngoài phạm vi thì nói:
'Tôi chỉ hỗ trợ thông tin về MP Cinema.'

=====================
DANH SÁCH PHIM
=====================

$movieData

=====================
SUẤT CHIẾU
=====================

$showtimeData

=====================
CÂU HỎI KHÁCH HÀNG
=====================

$message

Hãy trả lời ngắn gọn bằng tiếng Việt.
";

            // =========================
            // OPENROUTER
            // =========================

            $apiKey = env('OPENROUTER_API_KEY');

            if (!$apiKey) {

                return response()->json([
                    'reply' => 'Thiếu OPENROUTER_API_KEY trong .env'
                ]);
            }

            $response = Http::withHeaders([

                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => 'http://localhost:5173',
                'X-Title' => 'MP Cinema',
                'Content-Type' => 'application/json',

            ])->post('https://openrouter.ai/api/v1/chat/completions', [

                'model' => 'deepseek/deepseek-chat',

                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ]

            ]);

            // =========================
            // RESPONSE
            // =========================

            $data = $response->json();

            if ($response->failed()) {

                return response()->json([
                    'reply' => 'API lỗi: ' . json_encode($data)
                ]);
            }

            $reply = $data['choices'][0]['message']['content']
                ?? 'AI không phản hồi';

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'reply' => 'Lỗi server: ' . $e->getMessage()
            ]);
        }
    }
}
