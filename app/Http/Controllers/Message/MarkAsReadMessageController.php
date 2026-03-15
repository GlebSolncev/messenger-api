<?php

declare(strict_types=1);

namespace App\Http\Controllers\Message;

use App\Actions\Message\MarkAsReadMessageAction;
use App\Exceptions\ReceiverHasNotMessageException;
use App\Http\Controllers\Controller;
use App\Http\Requests\MarkAsReadMessageRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MarkAsReadMessageController extends Controller
{
    /**
     * @throws ReceiverHasNotMessageException
     */
    public function __invoke(
        MarkAsReadMessageRequest $request,
        MarkAsReadMessageAction  $action
    ): JsonResponse {
        $action->execute(
            $request->getMessageId(),
            $request->user()
        );

        return response()->json([], Response::HTTP_OK);
    }
}
