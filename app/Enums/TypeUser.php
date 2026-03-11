<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum TypeUser: string
{
    use InteractWithEnum;

    case CONTROLLEUR = 'CONTROLLEUR';
    case DEVELOPPEUR = 'DEVELOPPEUR';
    case ADMINISTRATEUR = 'ADMINISTRATEUR';
    case SUPER_ADMINISTRATEUR = 'SUPER_ADMINISTRATEUR';
    case RECEPTION = 'RECEPTION';
    case CAISSE = 'CAISSE';
    case SOUFFRE = 'SOUFFRE';
    case PALETTE = 'PALETTE';
    case EXPEDITION = 'EXPEDITION';

    public static function all(): array
    {
        return [
            'CONTROLLEUR' => self::CONTROLLEUR,
            'DEVELOPPEUR' => self::DEVELOPPEUR,
            'ADMINISTRATEUR' => self::ADMINISTRATEUR,
            'SUPER_ADMINISTRATEUR' => self::SUPER_ADMINISTRATEUR,
            'RECEPTION' => self::RECEPTION,
            'CAISSE' => self::CAISSE,
            'SOUFFRE' => self::SOUFFRE,
            'PALETTE' => self::PALETTE,
            'EXPEDITION' => self::EXPEDITION,
        ];
    }
}
