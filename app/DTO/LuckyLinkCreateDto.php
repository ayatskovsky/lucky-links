<?php

namespace App\DTO;

use Illuminate\Support\Str;

final readonly class LuckyLinkCreateDto implements DtoInterface
{
    public function __construct(
        public int $user_id,
        public string $token,
        public string $expires_at,
        public bool $is_active
    ) {}

    public static function fromArray(array $data): DtoInterface
    {
        return new LuckyLinkCreateDto(
            $data['user_id'],
            $data['token'] ?? Str::random(32),
            $data['expires_at'] ?? now()->addDays(7),
            $data['is_active'] ?? true
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->user_id,
            'token' => $this->token,
            'expires_at' => $this->expires_at,
            'is_active' => $this->is_active,
        ];
    }
}
