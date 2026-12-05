@extends('layouts.app')

@section('title', 'Certificate Verification - Nigeria Immigration Service')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 py-8">
    <div class="bg-white rounded-lg shadow-lg border border-slate-200 overflow-hidden text-center p-8 space-y-6">
        @if($certificate && $certificate->status === 'valid')
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto border-4 border-emerald-200">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div class="space-y-1">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-extrabold px-3 py-1 rounded-full border border-emerald-300">
                    OFFICIALLY VERIFIED CERTIFICATE
                </span>
                <h2 class="text-slate-900 mt-2">Nigeria Immigration Service</h2>
                <p class="caption-text text-slate-500">Official Certificate Verification Portal (NIS-DA)</p>
            </div>

            <div class="bg-slate-50 p-6 rounded-lg border border-slate-200 text-left space-y-3 body-text">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Certificate Number:</span>
                    <span class="font-bold text-slate-900">{{ $certificate->certificate_number }}</span>
                </div>

                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Awarded Officer:</span>
                    <span class="font-semibold text-slate-900">{{ $certificate->officer->full_name }}</span>
                </div>

                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Rank:</span>
                    <span class="font-medium text-slate-800">{{ $certificate->officer->rank->name ?? 'NIS Officer' }}</span>
                </div>

                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Course Title:</span>
                    <span class="font-semibold text-nis-green">{{ $certificate->course->title }}</span>
                </div>

                <div class="flex justify-between">
                    <span class="text-slate-500">Issue Date:</span>
                    <span class="font-medium text-slate-800">{{ $certificate->issue_date->format('d F Y') }}</span>
                </div>
            </div>

            <div class="caption-text text-slate-400">
                Verification Hash Token: <code class="bg-slate-100 px-2 py-0.5 rounded text-slate-600">{{ substr($token, 0, 16) }}...</code>
            </div>
        @else
            <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto border-4 border-red-200">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>

            <div class="space-y-2">
                <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full border border-red-300">
                    UNVERIFIED / INVALID CERTIFICATE
                </span>
                <h3 class="text-slate-900">Certificate Record Not Found</h3>
                <p class="body-text text-slate-600">The provided verification token is either invalid, expired, or has been revoked by institutional administrators.</p>
            </div>
        @endif
    </div>
</div>
@endsection
