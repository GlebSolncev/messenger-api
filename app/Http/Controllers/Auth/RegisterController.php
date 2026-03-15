<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterAction;
use App\Exceptions\StoreUserException;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisterController extends Controller
{
    /**
     * @throws StoreUserException
     */
    public function __invoke(
        RegisterRequest $request,
        RegisterAction $action
    ): JsonResource {
        return UserResource::make(
            $action->execute($request->getData())
        );
    }
}
