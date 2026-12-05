@extends('layouts.app')

@section('title', 'My Examinations - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <div>
        <h2>Formal Examinations Directory</h2>
        <p class="caption-text text-slate-500">Scheduled officer assessment portals, countdown timers, and result notifications</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($examinations as $exam)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded">
                            FORMAL EXAMINATION
                        </span>
                        <span class="caption-text text-slate-400 font-mono">{{ $exam->exam_code }}</span>
                    </div>

                    <h4 class="text-slate-900">{{ $exam->title }}</h4>
                    <p class="caption-text text-slate-600 leading-relaxed">{{ $exam->instructions }}</p>

                    <div class="caption-text text-slate-500 space-y-1 bg-slate-50 p-3 rounded-lg border border-slate-100 text-xs">
                        <div>Duration: <strong class="text-slate-800">{{ $exam->duration_minutes }} Minutes</strong></div>
                        <div>Pass Mark Threshold: <strong class="text-slate-800">{{ $exam->pass_mark_percentage }}%</strong></div>
                    </div>
                </div>

                <div class="pt-2 flex justify-between items-center">
                    <span class="caption-text font-bold text-emerald-700">Status: Active Portal</span>
                    <a href="{{ route('examinations.show', ['uuid' => $exam->uuid]) }}" class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-semibold px-5 py-2.5 rounded-lg transition shadow-md">
                        Enter Exam Portal &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
