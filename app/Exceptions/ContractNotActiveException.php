<?php

namespace App\Exceptions;

use Exception;

class ContractNotActiveException extends Exception
{
   protected $message = 'This contract not active';
}
