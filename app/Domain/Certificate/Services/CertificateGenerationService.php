<?php

namespace App\Domain\Certificate\Services;

use App\Domain\Certificate\ValueObjects\VerificationToken;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Officer;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CertificateGenerationService
{
    public function issueForCourse(Officer $officer, Course $course): Certificate
    {
        // Check if officer already holds a valid certificate for this course
        $existing = Certificate::where('officer_id', $officer->id)
            ->where('course_id', $course->id)
            ->where('status', 'valid')
            ->first();

        if ($existing) {
            return $existing;
        }

        $token = VerificationToken::generate();
        $certNumber = 'NIS-CERT-' . date('Y') . '-' . strtoupper(Str::random(6));

        $certificate = Certificate::create([
            'uuid' => (string) Str::uuid(),
            'certificate_number' => $certNumber,
            'verification_token' => $token->getValue(),
            'officer_id' => $officer->id,
            'course_id' => $course->id,
            'issue_date' => Carbon::now(),
            'status' => 'valid',
            'qr_code_path' => 'certificates/qr/' . $token->getValue() . '.svg',
            'pdf_path' => 'certificates/pdf/' . $certNumber . '.pdf',
        ]);

        return $certificate;
    }
}
