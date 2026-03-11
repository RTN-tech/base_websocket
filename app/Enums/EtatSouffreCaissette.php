<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum EtatSouffreCaissette: string
{
    use InteractWithEnum;
    case DISPO = 'DISPO';
    case NON_DISPO = 'NON_DISPO';

}
