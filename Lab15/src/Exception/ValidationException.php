<?php
declare(strict_types=1);

namespace App\Exception;

final class ValidationException extends \RuntimeException
{
    public function __construct(public readonly array $errors)
    {
        parent::__construct('Validation failed', 422);
    }
}