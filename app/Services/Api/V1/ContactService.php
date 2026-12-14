<?php

namespace App\Services\Api\V1\ContactService; // Mevcut namespace'in: App\Services\Api\V1

use App\Models\Api\V1\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactService
{
    public function paginateForUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return Contact::query()
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function createForUser(int $userId, array $data): Contact
    {
        return Contact::create([
            'user_id' => $userId,
            'contact_user_id' => $data['contact_user_id'] ?? null,
            'name' => $data['name'],
            'username' => $data['username'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'email' => $data['email'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? null,
            'is_blocked' => $data['is_blocked'] ?? false,
        ]);
    }

    public function findForUser(int $userId, Contact $contact): Contact
    {
        abort_unless((int) $contact->user_id === $userId, 403);

        return $contact;
    }

    public function updateForUser(int $userId, Contact $contact, array $data): Contact
    {
        abort_unless((int) $contact->user_id === $userId, 403);

        $contact->update($data);

        return $contact->fresh();
    }

    public function deleteForUser(int $userId, Contact $contact): void
    {
        abort_unless((int) $contact->user_id === $userId, 403);

        $contact->delete();
    }
}