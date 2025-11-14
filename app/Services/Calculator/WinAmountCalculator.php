<?php

namespace App\Services\Calculator;

final readonly class WinAmountCalculator
{
    public static function calculate(int $number, bool $win): int
    {
        return match (true) {
            ! $win => 0,
            $number > 900 => (int) ($number * 0.7),
            $number > 600 => (int) ($number * 0.5),
            $number > 300 => (int) ($number * 0.3),
            default => (int) ($number * 0.1),
        };
    }
}
