<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Dto\CredentialData;
use App\Eloquent\UserEloquent;
use App\Exceptions\FoundUserException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

readonly class LoginAction
{
    public function __construct(
        private UserEloquent $userRepository
    ) {
    }

    /**
     * @throws FoundUserException
     */
    public function execute(CredentialData $data): string
    {
        $user = $this->userRepository->findByEmail($data->email);

        if (!Hash::check($data->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $user->createToken('token')->plainTextToken;
    }
}
