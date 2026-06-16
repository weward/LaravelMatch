<?php

namespace App\Http\Controllers\Inbox;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Models\Inbox;
use App\Models\Message;
use App\Services\MessageService;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    /**
     * Create a new Message
     */
    public function store(StoreMessageRequest $request, Inbox $inbox)
    {
        Gate::authorize('store', [Message::class, $inbox]);

        $message = $this->messageService->save($inbox, $request->all());
        if (!$message) {
            return response()->json(['message' => 'Failed to send message'], 500);
        }

        return response()->json(['message' => $message], 200);
    }
}
