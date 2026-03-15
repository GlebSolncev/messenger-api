<?php

declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Actions\User\ListUserAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUserController extends Controller
{
    public function __invoke(Request $request, ListUserAction $action): JsonResource
    {
        return UserResource::collection($action->execute($request->user()));
    }
}
