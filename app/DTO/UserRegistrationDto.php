<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class UserRegistrationDto implements DtoInterface
{
    public function __construct(
        public string $username,
        public string $phonenumber,
    ) {}

    public static function fromArray(array $data): DtoInterface
    {
        return new self(
            username: $data['username'],
            phonenumber: $data['phonenumber'],
        );
    }

    public function toArray(): array
    {
        return [
            'username' => $this->username,
            'phonenumber' => $this->phonenumber,
        ];
    }
}
