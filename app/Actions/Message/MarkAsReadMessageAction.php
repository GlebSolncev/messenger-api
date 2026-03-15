<?php

declare(strict_types=1);

namespace App\Actions\Message;

use App\Eloquent\MessageEloquent;
use App\Exceptions\ReceiverHasNotMessageException;
use App\Models\User;

readonly class MarkAsReadMessageAction
{
    public function __construct(
        private MessageEloquent $messageEloquent
    ) {
    }

    /**
     * @throws ReceiverHasNotMessageException
     */
    public function execute(int $messageId, User $user): void
    {
        $status = $this->messageEloquent->checkReceiver($messageId, $user->id);
        if (!$status) {
            throw new ReceiverHasNotMessageException('Receiver has not message');
        }

        $this->messageEloquent->setRead($messageId);
    }
}
