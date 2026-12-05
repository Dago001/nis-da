@extends('layouts.app')

@section('title', 'My Certificates - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <div>
        <h2>My Issued Digital Certificates</h2>
        <p class="caption-text text-slate-500">Digitally verifiable completion credentials protected by SHA-256 tokens and public QR code scanning</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($certificates as $cert)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <div class="flex justify-between items-start">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-nis-gold text-nis-green rounded-full flex items-center justify-center font-bold border-2 border-white shadow">
                            NIS
                        </div>
                        <div>
                            <span class="caption-text text-slate-400 font-mono">No: {{ $cert->certificate_number }}</span>
                            <h4 class="text-slate-900">{{ $cert->course->title ?? 'Institutional Certification' }}</h4>
                        </div>
                    </div>
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-300">
                        {{ strtoupper($cert->status) }}
                    </span>
                </div>

                <div class="bg-slate-50 p-4 rounded-lg border border-slate-100 text-xs space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span>Awarded Officer:</span>
                        <strong class="text-slate-900">{{ $officer->full_name }} ({{ $officer->service_number }})</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Issue Date:</span>
                        <strong class="text-slate-900">{{ $cert->issue_date ? $cert->issue_date->format('d M Y') : 'Today' }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Verification Token:</span>
                        <code class="text-slate-700 bg-slate-200 px-1.5 py-0.5 rounded">{{ substr($cert->verification_token, 0, 16) }}...</code>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('certificate.verify', ['token' => $cert->verification_token]) }}" target="_blank" class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                        View QR Verification Portal
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-xl border border-slate-200 text-center text-slate-500">
                <p class="body-text">No digital certificates issued yet. Complete mandatory training courses to earn credentials.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
