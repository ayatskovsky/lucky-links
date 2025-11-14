<?php

namespace App\DTO;

final readonly class LuckyHistoryCreateDto implements DtoInterface
{
    public function __construct(
        public int $lucky_link_id,
        public int $number,
        public bool $win,
        public int $win_amount,
    ) {}

    public static function fromArray($data): DtoInterface
    {
        return new LuckyHistoryCreateDto(
            $data['lucky_link_id'],
            $data['number'],
            $data['win'],
            $data['win_amount'],
        );
    }

    public function toArray(): array
    {
        return [
            'lucky_link_id' => $this->lucky_link_id,
            'number' => $this->number,
            'win' => $this->win,
            'win_amount' => $this->win_amount,
        ];
    }
}
