<?php

namespace App\Enums;

use Kongulov\Traits\InteractWithEnum;

enum TypeMvmtTresorerie: string
{
    use InteractWithEnum;
    case DEBIT = 'DEBIT';
    case CREDIT = 'CREDIT';
}
