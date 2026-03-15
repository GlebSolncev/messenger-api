<?php

declare(strict_types=1);

namespace App\Eloquent;

use App\Dto\CredentialData;
use App\Exceptions\FoundUserException;
use App\Exceptions\StoreUserException;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Throwable;

class UserEloquent
{
    public function transformModalByData(CredentialData $data): User
    {
        $user = new User();
        $user->name = $data->name;
        $user->email = $data->email;
        $user->password = $data->password;

        return $user;
    }

    /**
     * @throws StoreUserException
     */
    public function save(User $user): void
    {
        try {
            $user->save();
        } catch (Throwable $exception) {
            throw new StoreUserException('Store user failed', previous: $exception);
        }
    }

    /**
     * @throws FoundUserException
     */
    public function findByEmail(string $email): User
    {
        return User::query()->firstWHere('email', $email)
            ?? throw new FoundUserException('User not found');
    }

    /**
     * @return Paginator<int, User>
     */
    public function getPaginate(int $excludeId = null): Paginator
    {
        $query = User::query();
        if ($excludeId) {
            $query->whereNot('id', $excludeId);
        }

        return $query->paginate();
    }
}
