<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Officer\DTOs\OfficerOnboardingData;

use App\Domain\Officer\ValueObjects\ServiceNumber;
use App\Domain\Training\Engine\RankTrainingAssignmentEngine;
use App\Http\Controllers\Controller;
use App\Models\Officer;
use App\Models\OfficerRankHistory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OfficerController extends Controller
{
    public function onboard(Request $request, RankTrainingAssignmentEngine $engine): JsonResponse
    {
        $validated = $request->validate([
            'service_number' => ['required', 'string'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'surname' => ['required', 'string', 'max:100'],
            'rank_id' => ['required', 'integer', 'exists:ranks,id'],
            'department_id' => ['nullable', 'integer', 'exists:organizational_units,id'],
            'formation_id' => ['nullable', 'integer', 'exists:organizational_units,id'],
            'email' => ['nullable', 'email', 'unique:users,email'],
        ]);

        // Enforce strict numeric string validation
        try {
            $serviceNumber = new ServiceNumber($validated['service_number']);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => ['service_number' => ['Service Number must contain numbers only (e.g. 12345 or 001234).']],
            ], 422);
        }

        // Check DB uniqueness on service_number
        if (Officer::where('service_number', $serviceNumber->getValue())->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'An officer with this Service Number is already registered.',
                'errors' => ['service_number' => ['Service Number already exists.']],
            ], 409);
        }

        DB::beginTransaction();
        try {
            $user = User::create([
                'uuid' => (string) Str::uuid(),
                'email' => $validated['email'] ?? null,
                'password' => Hash::make(Str::random(16)),
                'status' => 'active',
            ]);

            $officer = Officer::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => $user->id,
                'service_number' => $serviceNumber->getValue(),
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'surname' => $validated['surname'],
                'rank_id' => $validated['rank_id'],
                'department_id' => $validated['department_id'] ?? null,
                'formation_id' => $validated['formation_id'] ?? null,
                'onboarding_source' => 'manual_admin',
                'compliance_status' => 'compliant',
            ]);

            OfficerRankHistory::create([
                'officer_id' => $officer->id,
                'rank_id' => $officer->rank_id,
                'promoted_at' => now(),
                'authorized_by_user_id' => $user->id,
                'remarks' => 'Initial onboarding rank assignment',
            ]);

            // Execute Training Requirement Engine
            $assignments = $engine->evaluateAndAssign($officer, 'rank_rule');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Officer onboarded successfully.',
                'data' => [
                    'uuid' => $officer->uuid,
                    'service_number' => $officer->service_number,
                    'full_name' => $officer->full_name,
                    'assigned_courses_count' => count($assignments),
                ],
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to onboard officer: ' . $e->getMessage(),
            ], 500);
        }
    }
}
