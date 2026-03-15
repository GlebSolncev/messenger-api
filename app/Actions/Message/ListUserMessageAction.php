<?php

declare(strict_types=1);

namespace App\Actions\Message;

use App\Eloquent\MessageEloquent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;

readonly class ListUserMessageAction
{
    public function __construct(
        private MessageEloquent $messageEloquent
    ) {
    }

    /**
     * @return Paginator<int, Message>
     */
    public function execute(User $user): Paginator
    {
        return $this->messageEloquent->getPaginateUnreadMessagesByUserId($user->id);
    }
}
