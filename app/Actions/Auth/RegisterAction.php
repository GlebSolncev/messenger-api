<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Dto\CredentialData;
use App\Eloquent\UserEloquent;
use App\Exceptions\StoreUserException;
use App\Models\User;

class RegisterAction
{
    public function __construct(
        private UserEloquent $userRepository
    ) {
    }

    /**
     * @throws StoreUserException
     */
    public function execute(CredentialData $data): User
    {
        $model = $this->userRepository->transformModalByData($data);

        $this->userRepository->save($model);

        return $model;
    }
}
