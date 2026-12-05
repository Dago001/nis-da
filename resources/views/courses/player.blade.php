@extends('layouts.app')

@section('title', $course->title . ' - NIS Digital Academy')

@section('content')
<div class="space-y-4">
    <!-- Course Title Breadcrumb -->
    <div class="flex items-center space-x-2 text-sm text-slate-500">
        <a href="{{ route('dashboard') }}" class="hover:text-nis-green font-medium">Dashboard</a>
        <span>/</span>
        <span class="text-slate-900 font-semibold">{{ $course->title }}</span>
    </div>

    <!-- Course Player Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Viewport (2 Columns) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-black rounded-xl aspect-video flex items-center justify-center text-white relative shadow-2xl overflow-hidden border border-slate-800">
                @if($currentLesson && $currentLesson->type === 'video' && $currentLesson->video_url)
                    @php
                        $videoUrl = $currentLesson->video_url;
                        $isYouTube = str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be');
                        if ($isYouTube) {
                            preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $videoUrl, $matches);
                            $youtubeId = $matches[1] ?? 'dQw4w9WgXcQ';
                            $iframeUrl = "https://www.youtube.com/embed/{$youtubeId}?autoplay=0&rel=0";
                        }
                    @endphp

                    @if($isYouTube)
                        <iframe class="w-full h-full rounded-xl" src="{{ $iframeUrl }}" title="{{ $currentLesson->title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    @else
                        <video controls playsinline class="w-full h-full object-contain rounded-xl" preload="auto">
                            <source src="{{ $videoUrl }}" type="video/mp4">
                            <source src="https://vjs.zencdn.net/v/oceans.mp4" type="video/mp4">
                            <p class="p-6 text-center text-slate-300">
                                Your browser does not support HTML5 video streaming. 
                                <a href="{{ $videoUrl }}" target="_blank" class="text-nis-gold underline">Click here to download or play video directly.</a>
                            </p>
                        </video>
                    @endif
                @else
                    <div class="p-8 text-slate-200 space-y-4 max-w-2xl text-left">
                        <div class="flex items-center space-x-2 text-nis-gold text-xs font-bold uppercase tracking-wider">
                            <span class="bg-nis-gold text-nis-green px-2 py-0.5 rounded">DOCUMENT / TEXT LESSON</span>
                            <span>Lesson {{ $currentLesson->sort_order ?? 1 }}</span>
                        </div>
                        <h3 class="text-white border-b border-slate-700 pb-3">{{ $currentLesson->title ?? $course->title }}</h3>
                        <div class="body-text text-slate-300 leading-relaxed space-y-3">
                            {!! nl2br(e($currentLesson->content ?? 'Select a lesson from the curriculum sidebar to begin.')) !!}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Player Controls & Lesson Information -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded">
                            {{ strtoupper($currentLesson->type ?? 'lesson') }}
                        </span>
                        <span class="caption-text text-slate-500">{{ $currentLesson->duration_minutes ?? 15 }} Minutes Duration</span>
                    </div>
                    <h4 class="text-slate-900 mt-1">{{ $currentLesson->title ?? $course->title }}</h4>
                    <p class="caption-text text-slate-500 mt-0.5">Primary Instructor: {{ $course->primaryInstructor->email ?? 'NIS Senior Instructor' }}</p>
                </div>

                <div class="flex items-center space-x-3">
                    <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 caption-text font-medium px-4 py-2.5 rounded-lg transition">
                        Previous Lesson
                    </button>
                    <button class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-semibold px-5 py-2.5 rounded-lg transition shadow-md flex items-center space-x-2">
                        <span>Mark Complete & Next</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Curriculum Sidebar (1 Column) -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-full">
            <div class="p-4 bg-slate-50 border-b border-slate-200">
                <h4 class="text-slate-900">Course Curriculum</h4>
                <p class="caption-text text-slate-500">{{ $allLessons->count() }} Lessons • {{ $course->sections->count() }} Modules</p>
            </div>

            <div class="divide-y divide-slate-100 overflow-y-auto max-h-[600px]">
                @foreach($course->sections as $section)
                    <div class="p-3 bg-slate-100/70 font-bold caption-text text-slate-800 border-t border-slate-200 flex justify-between items-center">
                        <span>{{ $section->title }}</span>
                        <span class="text-xs text-slate-500 font-normal">{{ $section->lessons->count() }} Items</span>
                    </div>
                    @foreach($section->lessons as $lesson)
                        <a href="{{ route('courses.player.lesson', ['uuid' => $course->uuid, 'lessonId' => $lesson->id]) }}"
                           class="p-3.5 block hover:bg-slate-50 transition flex justify-between items-center {{ ($currentLesson && $currentLesson->id === $lesson->id) ? 'bg-emerald-50 border-l-4 border-nis-green font-semibold text-nis-green' : 'text-slate-700' }}">
                            <div class="flex items-center space-x-3">
                                @if($lesson->type === 'video')
                                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                @endif
                                <span class="caption-text text-sm leading-tight">{{ $lesson->title }}</span>
                            </div>
                            <span class="caption-text text-xs text-slate-400 font-mono ml-2">{{ $lesson->duration_minutes }}m</span>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
