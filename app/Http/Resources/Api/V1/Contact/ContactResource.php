<?php

namespace App\Http\Resources\Api\V1\Contact;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'contact_user_id' => $this->contact_user_id,
            'name' => $this->name,
            'username' => $this->username,
            'phone_number' => $this->phone_number,
            'phoneNumber' => $this->phone_number,
            'email' => $this->email,
            'avatar_url' => $this->avatar_url,
            'avatarUrl' => $this->avatar_url,
            'is_blocked' => (bool) $this->is_blocked,
            'isBlocked' => (bool) $this->is_blocked,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}