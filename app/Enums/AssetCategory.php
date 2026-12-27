<?php

namespace App\Enums;

enum AssetCategory: string
{
    case Pc = 'pc';
    case Monitor = 'monitor';
    case Mouse = 'mouse';
    case Printer = 'printer';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Pc => 'PC / Laptop',
            self::Monitor => 'Monitor',
            self::Mouse => 'Mouse',
            self::Printer => 'Printer',
            self::Other => 'Other',
        };
    }
}