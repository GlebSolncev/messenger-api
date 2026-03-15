<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dto\CredentialData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<Password|string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'bail', 'string', 'max:255'],
            'email' => ['required', 'bail', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'bail', Password::defaults()]
        ];
    }

    public function getData(): CredentialData
    {
        return CredentialData::from($this->validated());
    }
}
