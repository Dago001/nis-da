@extends('layouts.app')

@section('title', 'Examination Result - ' . $examination->title)

@section('content')
<div class="max-w-2xl mx-auto space-y-6 py-6">
    <div class="bg-white rounded-lg shadow-md border border-slate-200 p-8 text-center space-y-6">
        @if($attempt->passed)
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto border-4 border-emerald-200">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div class="space-y-1">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-extrabold px-3 py-1 rounded-full border border-emerald-300">
                    EXAMINATION PASSED
                </span>
                <h2 class="text-slate-900 mt-2">{{ $examination->title }}</h2>
                <p class="caption-text text-slate-500">Official Result Notification for Officer {{ $officer->full_name }}</p>
            </div>

            <div class="bg-slate-50 p-6 rounded-lg border border-slate-200 space-y-3 body-text text-left">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Candidate Service No:</span>
                    <span class="font-bold text-slate-900">{{ $officer->service_number }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Final Score Achieved:</span>
                    <span class="font-extrabold text-nis-green text-lg">{{ number_format($attempt->score, 1) }}%</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="text-slate-500">Required Pass Mark:</span>
                    <span class="font-medium text-slate-800">{{ $examination->pass_mark_percentage }}%</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Completion Timestamp:</span>
                    <span class="font-medium text-slate-800">{{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : 'Now' }}</span>
                </div>
            </div>

            <div class="pt-2 flex justify-center space-x-4">
                <a href="{{ route('dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-5 py-2.5 rounded transition caption-text">
                    Back to Dashboard
                </a>
            </div>
        @else
            <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto border-4 border-red-200">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <div class="space-y-1">
                <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full border border-red-300">
                    EXAMINATION UNSUCCESSFUL
                </span>
                <h3 class="text-slate-900 mt-2">{{ $examination->title }}</h3>
            </div>
        @endif
    </div>
</div>
@endsection
