<?php

namespace App\Services\Api\V1;

use App\Models\Api\V1\Message;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MessageService
{
    public function paginateForUser(int $userId, ?int $withUserId = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = Message::query();

        if ($withUserId !== null) {
            $query->where(function ($q) use ($userId, $withUserId) {
                $q->where(function ($sub) use ($userId, $withUserId) {
                    $sub->where('sender_id', $userId)
                        ->where('receiver_id', $withUserId);
                })->orWhere(function ($sub) use ($userId, $withUserId) {
                    $sub->where('sender_id', $withUserId)
                        ->where('receiver_id', $userId);
                });
            });
        } else {
            $query->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            });
        }

        return $query->orderBy('id', 'asc')->paginate($perPage);
    }

    public function sendMessage(int $senderId, array $data): Message
    {
        $receiverId = (int) $data['receiver_id'];
        abort_if($senderId === $receiverId, 422, 'Kendinize mesaj gönderemezsiniz.');

        return Message::create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'body' => trim((string) $data['body']),
        ]);
    }

    public function findForUser(int $userId, Message $message): Message
    {
        abort_unless(
            (int) $message->sender_id === $userId || (int) $message->receiver_id === $userId,
            403
        );

        return $message;
    }

    public function markAsRead(int $userId, Message $message): Message
    {
        abort_unless((int) $message->receiver_id === $userId, 403);

        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return $message->fresh();
    }

    public function deleteForSender(int $userId, Message $message): void
    {
        abort_unless((int) $message->sender_id === $userId, 403);

        $message->delete();
    }
}