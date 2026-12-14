<?php

namespace App\Services;

use App\Models\Auth;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AuthService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Auth::query()->latest()->paginate($perPage);
    }

    public function find(Auth $auth): Auth
    {
        return $auth;
    }

    public function create(array $data): Auth
    {
        return Auth::query()->create($data);
    }

    public function update(Auth $auth, array $data): Auth
    {
        $auth->update($data);

        return $auth->fresh();
    }

    public function delete(Auth $auth): void
    {
        $auth->delete();
    }
}
