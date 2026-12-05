@extends('layouts.app')

@section('title', 'Learner Dashboard - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <!-- Officer Header Card -->
    <div class="bg-white rounded-lg p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-full bg-nis-green text-white font-bold flex items-center justify-center text-2xl border-2 border-nis-gold">
                {{ substr($officer->first_name, 0, 1) }}{{ substr($officer->surname, 0, 1) }}
            </div>
            <div>
                <h2>{{ $officer->full_name }}</h2>
                <div class="flex flex-wrap gap-2 items-center caption-text text-slate-600 mt-1">
                    <span class="font-semibold text-slate-900">Service No: {{ $officer->service_number }}</span>
                    <span>•</span>
                    <span class="bg-slate-100 px-2 py-0.5 rounded text-slate-800 font-medium">{{ $officer->rank->name ?? 'Officer' }} ({{ $officer->rank->code ?? '' }})</span>
                    <span>•</span>
                    <span>{{ $officer->department->name ?? 'Border Management' }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-end space-y-1">
            <div class="flex items-center space-x-2">
                <span class="caption-text text-slate-500">Compliance Status:</span>
                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-300">
                    Compliant ({{ $compliancePercentage }}%)
                </span>
            </div>
            <p class="caption-text text-slate-400">Assigned Courses: {{ $completedCount }} / {{ $totalCount }} Completed</p>
        </div>
    </div>

    <!-- Prominent My Required Training Section -->
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="text-nis-green flex items-center gap-2">
                <svg class="w-6 h-6 text-nis-gold" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                My Required Training
            </h3>
            <span class="caption-text text-slate-500">Institutional Rank & Department Requirements</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($requiredAssignments as $assignment)
                <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div class="p-5 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-red-200">
                                Mandatory Training
                            </span>
                            <span class="caption-text text-slate-500">
                                Due: {{ $assignment->due_date ? $assignment->due_date->format('d M Y') : 'No Deadline' }}
                            </span>
                        </div>

                        <h4>{{ $assignment->course->title }}</h4>
                        <p class="body-text text-slate-600 line-clamp-2 text-sm">
                            {{ $assignment->course->short_description }}
                        </p>

                        <div class="caption-text text-slate-500 space-y-1">
                            <div><span class="font-medium text-slate-700">Course Code:</span> {{ $assignment->course->course_code }}</div>
                            <div><span class="font-medium text-slate-700">Duration:</span> {{ $assignment->course->estimated_duration_hours }} Hours</div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                        <span class="caption-text font-semibold text-slate-700">Status: Not Started</span>
                        <a href="{{ route('courses.player', ['uuid' => $assignment->course->uuid]) }}" class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-medium px-4 py-2 rounded transition shadow-sm">
                            Start Course
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-lg text-center text-slate-500 border border-slate-200">
                    <p class="body-text">No required training assigned at this moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
