<?php

namespace App\Domain\Officer\Services;

use App\Domain\Officer\ValueObjects\ServiceNumber;

class NISPersonnelIntegrationService
{
    /**
     * Verify an officer using external NIS Personnel System API (Method 1).
     * If external service is unavailable or in fallback mode, returns null.
     */
    public function verifyOfficerFromExternalSystem(ServiceNumber $serviceNumber): ?array
    {
        // Mock integration endpoint interface
        // When actual NIS API endpoint URL and credentials are provided,
        // this service dispatches an authenticated HTTP call to the authoritative system.
        return null;
    }
}
