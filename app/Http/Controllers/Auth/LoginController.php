<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginAction;
use App\Exceptions\FoundUserException;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    /**
     * @throws FoundUserException
     */
    public function __invoke(LoginRequest $request, LoginAction $action): JsonResponse
    {
        $token = $action->execute($request->getData());

        return response()->json([
            'token' => $token,
        ]);
    }
}
