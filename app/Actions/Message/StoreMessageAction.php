<?php

declare(strict_types=1);

namespace App\Actions\Message;

use App\Dto\MessageData;
use App\Eloquent\MessageEloquent;
use App\Events\MessageSent;
use App\Exceptions\StoreMessageException;
use App\Models\Message;

readonly class StoreMessageAction
{
    public function __construct(
        private MessageEloquent $messageEloquent
    ) {
    }

    /**
     * @throws StoreMessageException
     */
    public function execute(MessageData $data): Message
    {
        $message = $this->messageEloquent->transformModalByData($data);
        $this->messageEloquent->save($message);

        broadcast(new MessageSent($message))->toOthers();

        return $message;
    }
}
