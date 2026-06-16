<?php

namespace App\Exceptions;

use Exception;

class ImageDeletionException extends Exception
{
    protected $statusCode;

    public function __construct($message = 'Image deletion failed.', $statusCode = 500)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }
}
