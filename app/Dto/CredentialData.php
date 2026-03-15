<?php

declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;

class CredentialData extends Data
{
    public ?string $name = null;

    public string $email;

    public string $password;
}
