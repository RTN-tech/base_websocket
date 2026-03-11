<?php

namespace App\Enums;
Use Kongulov\Traits\InteractWithEnum;

enum TypeFicheRecolte: string
{
    use InteractWithEnum;

    case RECEPTIONNEE = "RECEPTIONNEE";
    case NON_RECEPTIONNEE = "NON_RECEPTIONNEE";
    case ARRIVEE_ET_RECEPTIONNEE = "ARRIVEE_ET_RECEPTIONNEE";
    case ARRIVEE_ET_NON_RECEPTIONNEE = "ARRIVEE_ET_NON_RECEPTIONNEE";

}




