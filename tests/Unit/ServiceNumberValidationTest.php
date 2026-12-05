<?php

namespace Tests\Unit;

use App\Domain\Officer\ValueObjects\ServiceNumber;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ServiceNumberValidationTest extends TestCase
{
    public function test_valid_numeric_service_number(): void
    {
        $sn1 = new ServiceNumber('12345');
        $this->assertEquals('12345', $sn1->getValue());

        $sn2 = new ServiceNumber('001234');
        $this->assertEquals('001234', $sn2->getValue());
        $this->assertEquals('001234', (string) $sn2);
    }

    public function test_invalid_service_numbers_throw_exception(): void
    {
        $invalidNumbers = [
            'NIS/12345',
            'NIS-12345',
            '12345A',
            'A12345',
            '123-45',
            '123 45',
            '12.45',
            '123_45',
        ];

        foreach ($invalidNumbers as $invalid) {
            $caught = false;
            try {
                new ServiceNumber($invalid);
            } catch (InvalidArgumentException $e) {
                $caught = true;
            }
            $this->assertTrue($caught, "Expected '{$invalid}' to be rejected as an invalid Service Number.");
        }
    }
}
