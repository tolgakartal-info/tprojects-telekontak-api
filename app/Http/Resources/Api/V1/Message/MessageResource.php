<?php

namespace App\Http\Resources\Api\V1\Message;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sender_id' => $this->sender_id,
            'senderId' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'receiverId' => $this->receiver_id,
            'body' => $this->body,
            'read_at' => $this->read_at?->toISOString(),
            'readAt' => $this->read_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'createdAt' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}