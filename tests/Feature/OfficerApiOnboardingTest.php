<?php

namespace Tests\Feature;

use App\Models\Rank;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OfficerApiOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_onboard_valid_numeric_service_number(): void
    {
        $rank = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Assistant Superintendent I', 'code' => 'ASI-I', 'level' => 10]);

        $response = $this->postJson('/api/v1/officers/onboard', [
            'service_number' => '008899',
            'first_name' => 'Sunday',
            'surname' => 'Okonkwo',
            'rank_id' => $rank->id,
            'email' => 'sunday.okonkwo@nis-da.gov.ng',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'service_number' => '008899',
                    'full_name' => 'Sunday Okonkwo',
                ],
            ]);

        $this->assertDatabaseHas('officers', [
            'service_number' => '008899',
            'first_name' => 'Sunday',
            'surname' => 'Okonkwo',
        ]);
    }

    public function test_api_onboard_rejects_non_numeric_service_number(): void
    {
        $rank = Rank::create(['uuid' => (string) Str::uuid(), 'name' => 'Assistant Superintendent I', 'code' => 'ASI-I', 'level' => 10]);

        $response = $this->postJson('/api/v1/officers/onboard', [
            'service_number' => 'NIS/008899',
            'first_name' => 'Sunday',
            'surname' => 'Okonkwo',
            'rank_id' => $rank->id,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertDatabaseMissing('officers', [
            'first_name' => 'Sunday',
        ]);
    }
}
