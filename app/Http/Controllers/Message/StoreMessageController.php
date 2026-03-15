<?php

declare(strict_types=1);

namespace App\Http\Controllers\Message;

use App\Actions\Message\StoreMessageAction;
use App\Exceptions\StoreMessageException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreMessageController extends Controller
{
    /**
     * @throws StoreMessageException
     */
    public function __invoke(StoreMessageRequest $request, StoreMessageAction $action): JsonResponse
    {
        return response()->json(
            data: MessageResource::make(
                $action->execute($request->getData())
            ),
            status: Response::HTTP_CREATED
        );
    }
}
