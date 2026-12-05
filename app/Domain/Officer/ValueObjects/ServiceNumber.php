<?php

namespace App\Domain\Officer\ValueObjects;

use InvalidArgumentException;

class ServiceNumber
{
    private string $value;

    public function __construct(string $value)
    {
        $trimmed = trim($value);
        if (!self::isValid($trimmed)) {
            throw new InvalidArgumentException("Invalid Service Number '{$value}'. Service Number must contain numeric digits only (e.g. 12345 or 001234).");
        }
        $this->value = $trimmed;
    }

    public static function isValid(string $value): bool
    {
        return preg_match('/^[0-9]+$/', trim($value)) === 1;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
