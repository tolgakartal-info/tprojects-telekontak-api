<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Message\MessageResource;
use App\Models\Api\V1\Message;
use App\Services\Api\V1\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    public function __construct(protected MessageService $messageService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $userId = (int) $request->user()->id;
        $withUserId = $request->filled('with_user_id') ? (int) $request->integer('with_user_id') : null;
        $perPage = max(1, min(100, (int) $request->integer('per_page', 20)));

        $messages = $this->messageService->paginateForUser($userId, $withUserId, $perPage);

        return MessageResource::collection($messages);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'receiver_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::notIn([(int) $request->user()->id]),
            ],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = $this->messageService->sendMessage((int) $request->user()->id, $validated);

        return (new MessageResource($message))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Message $message): MessageResource
    {
        $item = $this->messageService->findForUser((int) $request->user()->id, $message);

        return new MessageResource($item);
    }

    public function markAsRead(Request $request, Message $message): MessageResource
    {
        $updated = $this->messageService->markAsRead((int) $request->user()->id, $message);

        return new MessageResource($updated);
    }

    public function destroy(Request $request, Message $message): JsonResponse
    {
        $this->messageService->deleteForSender((int) $request->user()->id, $message);

        return response()->json(['message' => 'Deleted successfully.']);
    }
}