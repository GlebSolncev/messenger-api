<?php

declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;

class MessageData extends Data
{
    public int $sender_id;

    public int $receiver_id;

    public string $content;
}
