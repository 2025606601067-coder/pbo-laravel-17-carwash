<?php

namespace App\Exceptions;

use Exception;

class CarWashBusinessException extends Exception
{
    protected string $errorCode;

    public function __construct(string $message, string $errorCode = 'BUSINESS_RULE_VIOLATION', int $code = 422)
    {
        parent::__construct($message, $code);
        $this->errorCode = $errorCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}