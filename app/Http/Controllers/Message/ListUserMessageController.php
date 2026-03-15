<?php

declare(strict_types=1);

namespace App\Http\Controllers\Message;

use App\Actions\Message\ListUserMessageAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ListUserMessageController extends Controller
{
    public function __invoke(
        Request $request,
        ListUserMessageAction $action
    ): ResourceCollection {
        return MessageResource::collection($action->execute($request->user()));
    }
}
