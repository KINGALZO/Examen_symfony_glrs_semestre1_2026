<?php

namespace App\Enum;

enum TypePrestation: string
{
    case ANALYSE = 'analyse';
    case ECHOGRAPHIE = 'echographie';

    public function label(): string
    {
        return match($this) {
            self::ANALYSE => 'Analyse',
            self::ECHOGRAPHIE => 'Échographie',
        };
    }
}
