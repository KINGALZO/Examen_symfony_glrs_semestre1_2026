<?php

namespace App\Enum;

enum TypeRv: string
{
    case PRESTATION = 'prestation';
    case CONSULTATION = 'consultation';

    public function label(): string
    {
        return match($this) {
            self::PRESTATION => 'Prestation',
            self::CONSULTATION => 'Consultation',
        };
    }
}
