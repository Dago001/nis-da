<?php

namespace App\Domain\Certificate\ValueObjects;

use Illuminate\Support\Str;

class VerificationToken
{
    private string $token;

    public function __construct(?string $token = null)
    {
        $this->token = $token ?? hash('sha256', Str::random(40) . microtime(true));
    }

    public static function generate(): self
    {
        return new self();
    }

    public function getValue(): string
    {
        return $this->token;
    }

    public function __toString(): string
    {
        return $this->token;
    }
}
