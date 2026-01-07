<?php

namespace App\Enum;

enum Specialite: string
{
    case GENERALISTE = 'generaliste';
    case OPHTALMOLOGISTE = 'ophtalmologiste';

    public function label(): string
    {
        return match($this) {
            self::GENERALISTE => 'Généraliste',
            self::OPHTALMOLOGISTE => 'Ophtalmologiste',
        };
    }
}
