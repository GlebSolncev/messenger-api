<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Eloquent\UserEloquent;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;

class ListUserAction
{
    public function __construct(
        private UserEloquent $userRepository
    ) {
    }

    /**
     * @return Paginator<int, User>
     */
    public function execute(User $user): Paginator
    {
        return $this->userRepository->getPaginate($user->getKey());
    }
}
