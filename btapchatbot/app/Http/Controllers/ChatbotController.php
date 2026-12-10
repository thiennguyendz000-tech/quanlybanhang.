<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;
use RuntimeException;

class ChatbotController extends Controller
{
    // Hiển thị trang chat
    public function index()
    {
        return view('chatbot');
    }

    // Nhận câu hỏi, gọi Gemini, trả JSON
    public function send(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Bạn chưa nhập câu hỏi.',
            'message.max' => 'Câu hỏi tối đa 1000 ký tự.',
        ]);

        $history = session('chat_history', []);

        try {
            $reply = $gemini->chat($history, $data['message']);
        } catch (RuntimeException $e) {
            return response()->json(['reply' => $e->getMessage()], 503);
        }

        // Chỉ lưu lịch sử khi gọi thành công; giữ 10 lượt gần nhất cho nhẹ
        $history[] = ['role' => 'user', 'text' => $data['message']];
        $history[] = ['role' => 'model', 'text' => $reply];
        session(['chat_history' => array_slice($history, -10)]);

        return response()->json(['reply' => $reply]);
    }

    // Xóa lịch sử, bắt đầu hội thoại mới
    public function reset()
    {
        session()->forget('chat_history');

        return response()->json(['ok' => true]);
    }
}
