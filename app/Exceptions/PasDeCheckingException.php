<?php

namespace App\Exceptions;

use Exception;

class PasDeCheckingException extends Exception
{
    protected $message = "L'employé n'a pas fait de checkin";
}
