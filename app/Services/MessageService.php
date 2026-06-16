<?php

namespace App\Services;

use App\Exceptions\MessageSendingFailedException;
use App\Models\Inbox;
use App\Models\Message;

class MessageService
{
    /**
     * Send the message 
     * 
     * @param Inbox  $inbox 
     * @param array  $data
     * 
     * @return Message|null
     */
    public function save($inbox, $data)
    {
        try {
            $message = $inbox->messages()->create([
                'sender_id' => auth()->user()->id,
                'content' => $data['content'],
            ]);

            return $message;
        } catch (\Throwable $th) {
            throw new MessageSendingFailedException();
        }
    }
}
