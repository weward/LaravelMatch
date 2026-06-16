<?php

namespace App\Services;

use App\Exceptions\InboxCreationFailedException;
use App\Models\Inbox;

class InboxService
{
    /**
     * Filter Inbox by specific User
     * 
     * @param int $userId
     * 
     * @return array
     */
    public function filter($userId, $withmessages = false)
    {
        $entities = Inbox::query()->participant($userId);

        if ($withmessages) {
            $entities = $entities->with(['messages']);
        }

        $entities = $entities->orderBy('id', 'DESC')->get();

        return $entities;
    }

    /**
     * Load Inbox of specified participants
     * 
     * @param int  $senderUserId
     * @param int  $recipientUserId
     * 
     * @return Inbox
     */
    public function loadConversation($senderUserId, $recipientUserId, $includeMessages = true)
    {
        $entity = Inbox::query()->with(['sender', 'recipient']);

        if ($includeMessages) {
            $entity = $entity->with(['messages']);
        }

        $entity = $entity->participants($senderUserId, $recipientUserId)->first();

        if (!$entity) {
            $entity = $this->createInbox($senderUserId, $recipientUserId);
        }

        return $entity;
    }

    /**
     * Create a new Inbox 
     * 
     * @param int  $senderUserId        Original sender (Auth User)
     * @param int  $recipientUserId     Recipient user
     * 
     * @return Inbox
     */
    public function createInbox($senderUserId, $recipientUserId)
    {
        try {
            $entity = Inbox::create([
                'sender_id' => $senderUserId,
                'recipient_id' => $recipientUserId,
            ]);

            return $entity;
        } catch (\Throwable $th) {
            throw new InboxCreationFailedException();
        }
    }
}
