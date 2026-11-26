<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function web(Request $request, ChatbotService $chatbot)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array|max:10',
            'history.*.role' => 'sometimes|in:user,assistant',
            'history.*.content' => 'sometimes|string',
        ]);

        $messages = [];
        if (isset($validated['history'])) {
            foreach ($validated['history'] as $item) {
                $messages[] = [
                    'role' => $item['role'] ?? 'user',
                    'content' => $item['content'] ?? '',
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $validated['message']];

        $user = Auth::user();
        $response = $chatbot->ask($messages, $user);

        return response()->json([
            'response' => $response,
        ]);
    }

    public function api(Request $request, ChatbotService $chatbot)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array|max:10',
            'history.*.role' => 'sometimes|in:user,assistant',
            'history.*.content' => 'sometimes|string',
        ]);

        $messages = [];
        if (isset($validated['history'])) {
            foreach ($validated['history'] as $item) {
                $messages[] = [
                    'role' => $item['role'] ?? 'user',
                    'content' => $item['content'] ?? '',
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $validated['message']];

        $user = Auth::user();
        $response = $chatbot->ask($messages, $user);

        return response()->json([
            'response' => $response,
        ]);
    }
}
