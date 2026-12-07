<?php
declare(strict_types=1);

namespace App\Exception;

final class ConflictException extends \RuntimeException
{
    public function __construct(string $message = 'Resource conflict')
    {
        parent::__construct($message, 409);
    }
}