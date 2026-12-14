<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AuthCollection extends ResourceCollection
{
    public $collects = AuthResource::class;

    public function toArray(Request $request): array
    {
        return $this->collection->toArray();
    }
}
