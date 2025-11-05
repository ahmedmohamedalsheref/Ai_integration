<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChatGPTService;

class AIController extends Controller
{
    protected $chat;

    public function __construct(ChatGPTService $chat)
    {
        $this->chat = $chat;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
        ]);

        $reply = $this->chat->ask($request->input('prompt'));

        return response()->json([
            'reply' => $reply
        ]);
    }
}
