<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dto\MessageData;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'sender_id' => ['required', 'exists:users,id'],
            'receiver_id' => ['required', 'exists:users,id'],
            'content' => ['required', 'string', 'max:5000'],
        ];
    }

    public function getData(): MessageData
    {
        return MessageData::from($this->validated());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sender_id' => $this->user()?->getAuthIdentifier(),
        ]);
    }
}
