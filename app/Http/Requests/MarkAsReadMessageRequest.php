<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $message_id
 */
class MarkAsReadMessageRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'message_id' => ['required', 'exists:messages,id'],
        ];
    }

    public function getMessageId(): int
    {
        return (int) $this->message_id;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'message_id' => $this->message_id,
        ]);
    }
}
