<?php

namespace App\Exceptions;

use Exception;

class InboxCreationFailedException extends Exception
{
    protected $statusCode;

    public function __construct($message = 'Inbox creation failed.', $statusCode = 500)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }
}
