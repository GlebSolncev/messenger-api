<?php

declare(strict_types=1);

namespace App\Eloquent;

use App\Dto\MessageData;
use App\Exceptions\StoreMessageException;
use App\Models\Message;
use Illuminate\Contracts\Pagination\Paginator;
use Throwable;

class MessageEloquent
{
    /**
     * @return Paginator<int, Message>
     */
    public function getPaginateUnreadMessagesByUserId(int $userId): Paginator
    {
        return Message::query()
            ->where('is_read', false)
            ->where('receiver_id', $userId)
            ->paginate();
    }
    public function checkReceiver(int $messageId, int $receiverId): bool
    {
        return Message::query()
            ->where('id', $messageId)
            ->where('receiver_id', $receiverId)
            ->exists();
    }

    public function setRead(int $messageId, bool $read = true): void
    {
        Message::query()
            ->where('id', $messageId)
            ->update(['is_read' => $read]);
    }

    public function transformModalByData(MessageData $data): Message
    {
        $message = new Message();
        $message->sender_id = $data->sender_id;
        $message->receiver_id = $data->receiver_id;
        $message->content = $data->content;

        return $message;
    }

    /**
     * @throws StoreMessageException
     */
    public function save(Message $message): void
    {
        try {
            $message->saveOrFail();
        } catch (Throwable $exception) {
            throw new StoreMessageException('Store message failed', previous: $exception);
        }
    }
}
