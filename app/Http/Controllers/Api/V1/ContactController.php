<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Contact\DestroyContactRequest;
use App\Http\Requests\Api\V1\Contact\IndexContactRequest;
use App\Http\Requests\Api\V1\Contact\ShowContactRequest;
use App\Http\Requests\Api\V1\Contact\StoreContactRequest;
use App\Http\Requests\Api\V1\Contact\UpdateContactRequest;
use App\Http\Resources\Api\V1\Contact\ContactCollection;
use App\Http\Resources\Api\V1\Contact\ContactResource;
use App\Models\Api\V1\Contact;
use App\Services\Api\V1\ContactService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function __construct(protected ContactService $contactService)
    {
    }

    public function index(IndexContactRequest $request): ContactCollection
    {
        $userId = (int) $request->user()->id;
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));
        $items = $this->contactService->paginateForUser($userId, $perPage);

        return new ContactCollection($items);
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $contact = $this->contactService->createForUser($userId, $request->validated());

        return (new ContactResource($contact))
            ->response()
            ->setStatusCode(201);
    }

    public function show(ShowContactRequest $request, Contact $contact): ContactResource
    {
        $userId = (int) $request->user()->id;
        $item = $this->contactService->findForUser($userId, $contact);

        return new ContactResource($item);
    }

    public function update(UpdateContactRequest $request, Contact $contact): ContactResource
    {
        $userId = (int) $request->user()->id;
        $updated = $this->contactService->updateForUser(
            $userId,
            $contact,
            $request->validated()
        );

        return new ContactResource($updated);
    }

    public function destroy(DestroyContactRequest $request, Contact $contact): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $this->contactService->deleteForUser($userId, $contact);

        return response()->json([
            'message' => 'Deleted successfully.',
        ]);
    }
}