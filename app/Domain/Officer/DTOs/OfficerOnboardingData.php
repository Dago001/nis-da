<?php

namespace App\Domain\Officer\DTOs;

use App\Domain\Officer\ValueObjects\ServiceNumber;

class OfficerOnboardingData
{
    public function __construct(
        public readonly ServiceNumber $serviceNumber,
        public readonly string $firstName,
        public readonly ?string $middleName,
        public readonly string $surname,
        public readonly int $rankId,
        public readonly ?int $zoneId = null,
        public readonly ?int $commandId = null,
        public readonly ?int $formationId = null,
        public readonly ?int $departmentId = null,
        public readonly ?int $unitId = null,
        public readonly ?string $email = null,
        public readonly ?string $phoneNumber = null,
        public readonly ?string $photographPath = null,
        public readonly string $onboardingSource = 'manual_admin'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            serviceNumber: new ServiceNumber($data['service_number']),
            firstName: $data['first_name'],
            middleName: $data['middle_name'] ?? null,
            surname: $data['surname'],
            rankId: (int) $data['rank_id'],
            zoneId: isset($data['zone_id']) ? (int) $data['zone_id'] : null,
            commandId: isset($data['command_id']) ? (int) $data['command_id'] : null,
            formationId: isset($data['formation_id']) ? (int) $data['formation_id'] : null,
            departmentId: isset($data['department_id']) ? (int) $data['department_id'] : null,
            unitId: isset($data['unit_id']) ? (int) $data['unit_id'] : null,
            email: $data['email'] ?? null,
            phoneNumber: $data['phone_number'] ?? null,
            photographPath: $data['photograph_path'] ?? null,
            onboardingSource: $data['onboarding_source'] ?? 'manual_admin'
        );
    }
}
