<?php

namespace App\Exceptions;

/**
 * Domain exception for business rule violations.
 *
 * Services throw this for every rule failure; controllers catch this single
 * type and map it to:
 *   response()->json(['error' => ['code' => $e->errorCode, 'message' => $e->getMessage()]], $e->httpStatus)
 */
class BusinessException extends \RuntimeException
{
    public function __construct(
        string $message,
        public string $errorCode,
        public int $httpStatus = 400,
    ) {
        parent::__construct($message);
    }
}
