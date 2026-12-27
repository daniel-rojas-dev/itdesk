<?php

namespace App\Enums;

enum AssetStatus: string
{
    case Available = 'available';
    case Assigned = 'assigned';
    case Maintenance = 'maintenance';
    case Retired = 'retired';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Assigned => 'Assigned',
            self::Maintenance => 'In Maintenance',
            self::Retired => 'Retired',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'bg-success',
            self::Assigned => 'bg-primary',
            self::Maintenance => 'bg-warning text-dark',
            self::Retired => 'bg-secondary',
        };
    }
}