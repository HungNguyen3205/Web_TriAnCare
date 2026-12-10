<?php

namespace App\Modules\Measurements\Services;

use RuntimeException;

class SampleRejected extends RuntimeException
{
    public function __construct(public string $errorCode, string $message)
    {
        parent::__construct($message);
    }
}
