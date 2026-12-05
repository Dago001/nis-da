<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateVerification;
use Illuminate\Http\Request;

class PublicVerificationController extends Controller
{
    public function verify(Request $request, string $token)
    {
        $certificate = Certificate::with(['officer.rank', 'course'])
            ->where('verification_token', $token)
            ->first();

        if ($certificate) {
            // Audit log public verification scan
            CertificateVerification::create([
                'certificate_id' => $certificate->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'result_status' => $certificate->status,
                'verified_at' => now(),
            ]);
        }

        return view('verification.certificate', [
            'certificate' => $certificate,
            'token' => $token,
        ]);
    }
}
