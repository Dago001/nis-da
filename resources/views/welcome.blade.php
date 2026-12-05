@extends('layouts.app')

@section('title', 'NIS Digital Academy (NIS-DA) - Institutional Learning Platform')

@section('content')
<div class="space-y-8 py-6">
    <!-- Hero Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-nis-green to-slate-900 text-white rounded-xl p-8 md:p-12 shadow-xl border border-slate-700 relative overflow-hidden">
        <div class="max-w-3xl space-y-4 relative z-10">
            <span class="bg-nis-gold text-nis-green text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                Official Enterprise LMS
            </span>
            <h2 class="text-white text-3xl md:text-4xl font-extrabold tracking-tight">
                Welcome to NIS Digital Academy (NIS-DA)
            </h2>
            <p class="body-text text-slate-200 leading-relaxed text-lg">
                Institutional learning, mandatory compliance training, and professional development platform for personnel of the Nigeria Immigration Service.
            </p>
            <div class="pt-4 flex flex-wrap gap-4">
                <a href="{{ route('dashboard') }}" class="bg-nis-gold hover:bg-yellow-400 text-nis-green font-bold px-6 py-3 rounded-lg shadow-md transition caption-text flex items-center gap-2">
                    <span>Go to Learner Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <a href="{{ route('certificate.verify', ['token' => 'sample-token']) }}" class="bg-white/10 hover:bg-white/20 text-white font-medium px-6 py-3 rounded-lg border border-white/20 transition caption-text">
                    Verify Certificate QR
                </a>
            </div>
        </div>
    </div>

    <!-- Core Identity Features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-2">
            <div class="w-12 h-12 bg-emerald-100 text-nis-green rounded-lg flex items-center justify-center font-bold text-xl mb-3">
                #
            </div>
            <h4>Service Number Onboarding</h4>
            <p class="caption-text text-slate-600">
                Identifies officers using numeric Service Numbers with rank-based training requirements.
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-2">
            <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-lg flex items-center justify-center font-bold text-xl mb-3">
                ⚡
            </div>
            <h4>Rank Training Engine</h4>
            <p class="caption-text text-slate-600">
                Automated mandatory course assignments dynamically configured by rank, department, and formation.
            </p>
        </div>

        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-2">
            <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-lg flex items-center justify-center font-bold text-xl mb-3">
                🛡️
            </div>
            <h4>Digital Certificates & Verification</h4>
            <p class="caption-text text-slate-600">
                Digitally verifiable certificates protected by SHA-256 tokens and public QR code scanning.
            </p>
        </div>
    </div>
</div>
@endsection
