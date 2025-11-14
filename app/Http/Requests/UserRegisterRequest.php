<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTO\DtoInterface;
use App\DTO\UserRegistrationDto;
use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:255'],
            'phonenumber' => ['required', 'string', 'max:20'],
        ];
    }

    public function toDto(): DtoInterface
    {
        return UserRegistrationDto::fromArray([
            'username' => $this->input('username'),
            'phonenumber' => $this->input('phonenumber'),
        ]);
    }
}
