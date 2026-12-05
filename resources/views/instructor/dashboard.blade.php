@extends('layouts.app')

@section('title', 'Instructor & Lecturer Portal - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <!-- Instructor Banner -->
    <div class="bg-gradient-to-r from-emerald-900 via-nis-green to-slate-900 text-white rounded-xl p-6 shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="bg-nis-gold text-nis-green text-xs font-extrabold px-2.5 py-0.5 rounded">
                    TEACHER / LECTURER PORTAL
                </span>
                <span class="caption-text text-emerald-200">Course Authoring & Candidate Evaluation</span>
            </div>
            <h2 class="text-white mt-1">Instructor Command Center</h2>
        </div>

        <div class="flex space-x-3">
            <a href="{{ route('instructor.courses.create') }}" class="bg-nis-gold hover:bg-yellow-400 text-nis-green caption-text font-bold px-4 py-2.5 rounded-lg transition shadow">
                + Create New Course
            </a>
            <a href="{{ route('instructor.grading') }}" class="bg-white/10 hover:bg-white/20 text-white caption-text font-semibold px-4 py-2.5 rounded-lg border border-white/20 transition">
                Grading Queue ({{ $pendingGrading }})
            </a>
        </div>
    </div>

    <!-- Instructor Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Authored Courses</span>
            <div class="text-3xl font-extrabold text-nis-green">{{ $courses->count() }}</div>
            <span class="text-xs text-slate-500">Published Curriculum</span>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Total Officer Learners Enrolled</span>
            <div class="text-3xl font-extrabold text-slate-900">{{ $totalStudentsEnrolled }}</div>
            <span class="text-xs text-emerald-600 font-semibold">Active Enrollment</span>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Pending Candidate Submissions</span>
            <div class="text-3xl font-extrabold text-amber-600">{{ $pendingGrading }}</div>
            <span class="text-xs text-slate-500">Exams Awaiting Review</span>
        </div>
    </div>

    <!-- Authored Courses Directory -->
    <div class="space-y-4">
        <h4>Authored Courses Directory</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded">
                                {{ strtoupper($course->difficulty) }}
                            </span>
                            <span class="caption-text text-slate-500 font-mono">{{ $course->course_code }}</span>
                        </div>
                        <h4 class="text-slate-900">{{ $course->title }}</h4>
                        <p class="caption-text text-slate-600 line-clamp-2">{{ $course->short_description }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-medium">{{ $course->sections->count() }} Modules • {{ $course->estimated_duration_hours }} Hours</span>
                        <a href="{{ route('courses.player', ['uuid' => $course->uuid]) }}" class="text-nis-green font-bold hover:underline">
                            Preview Course &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
