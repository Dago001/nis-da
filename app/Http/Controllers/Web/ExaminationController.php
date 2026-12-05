<?php

namespace App\Http\Controllers\Web;

use App\Domain\Certificate\Services\CertificateGenerationService;
use App\Http\Controllers\Controller;
use App\Models\Examination;
use App\Models\ExaminationAttempt;
use App\Models\Officer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExaminationController extends Controller
{
    public function show(string $uuid)
    {
        $examination = Examination::where('uuid', $uuid)->firstOrFail();
        $officer = Officer::where('service_number', '12345')->firstOrFail();

        // Get or create active examination attempt
        $attempt = ExaminationAttempt::firstOrCreate(
            [
                'examination_id' => $examination->id,
                'officer_id' => $officer->id,
                'status' => 'in_progress',
            ],
            [
                'uuid' => (string) Str::uuid(),
                'started_at' => Carbon::now(),
            ]
        );

        return view('examinations.show', [
            'examination' => $examination,
            'attempt' => $attempt,
            'officer' => $officer,
        ]);
    }

    public function submit(Request $request, string $uuid, CertificateGenerationService $certService)
    {
        $examination = Examination::where('uuid', $uuid)->firstOrFail();
        $officer = Officer::where('service_number', '12345')->firstOrFail();

        $attempt = ExaminationAttempt::where('examination_id', $examination->id)
            ->where('officer_id', $officer->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        // Calculate score (demo calculation)
        $score = 85.00;
        $passed = $score >= $examination->pass_mark_percentage;

        $attempt->update([
            'status' => 'submitted',
            'score' => $score,
            'passed' => $passed,
            'submitted_at' => Carbon::now(),
        ]);

        return redirect()->route('examinations.result', ['uuid' => $examination->uuid]);
    }

    public function result(string $uuid)
    {
        $examination = Examination::where('uuid', $uuid)->firstOrFail();
        $officer = Officer::where('service_number', '12345')->firstOrFail();

        $attempt = ExaminationAttempt::where('examination_id', $examination->id)
            ->where('officer_id', $officer->id)
            ->orderBy('created_at', 'desc')
            ->firstOrFail();

        return view('examinations.result', [
            'examination' => $examination,
            'attempt' => $attempt,
            'officer' => $officer,
        ]);
    }
}
