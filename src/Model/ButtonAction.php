<?php

namespace App\Model;

enum ButtonAction: string
{
    case LEARNING = 'learning';
    case REDUCE   = 'reduce';
    case MAINTAIN = 'maintain';
    case EXTEND   = 'extend';
    case UNKNOWN  = 'unknown';

    public function getDelta(): float
    {
        return match ($this) {
            self::LEARNING => -0.20,
            self::REDUCE   => -0.10,
            self::MAINTAIN => 0.00,
            self::EXTEND   => 0.15,
        };
    }
}
