@extends('layouts.app')

@section('title', 'Course Catalogue - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2>Institutional Course Catalogue</h2>
            <p class="caption-text text-slate-500">Explore mandatory, optional, and recommended digital learning programmes</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($courses as $course)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                <div class="p-6 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="bg-slate-100 text-slate-800 text-xs font-bold px-2.5 py-0.5 rounded border border-slate-200">
                            {{ $course->category->name ?? 'General' }}
                        </span>
                        <span class="caption-text text-slate-400 font-mono">{{ $course->course_code }}</span>
                    </div>

                    <h4 class="text-slate-900">{{ $course->title }}</h4>
                    <p class="body-text text-slate-600 line-clamp-2 text-sm">{{ $course->short_description }}</p>

                    <div class="caption-text text-slate-500 flex justify-between pt-2 border-t border-slate-100">
                        <span>Difficulty: <strong class="text-slate-700">{{ ucfirst($course->difficulty) }}</strong></span>
                        <span>Duration: <strong class="text-slate-700">{{ $course->estimated_duration_hours }}h</strong></span>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                    <span class="caption-text font-semibold text-emerald-700">Open Access</span>
                    <a href="{{ route('courses.player', ['uuid' => $course->uuid]) }}" class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                        Start Course
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $courses->links() }}
    </div>
</div>
@endsection
