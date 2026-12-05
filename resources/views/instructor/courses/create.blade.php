@extends('layouts.app')

@section('title', 'Create New Course - Instructor Portal')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h2>Author & Publish New Course</h2>
        <p class="caption-text text-slate-500">Design curriculum modules, video streams, and learning materials</p>
    </div>

    <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-md">
        <form action="{{ route('instructor.courses.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="caption-text font-semibold text-slate-700 block mb-1">Course Code (Unique)</label>
                    <input type="text" name="course_code" placeholder="e.g. NIS-CRS-006" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                </div>
                <div>
                    <label class="caption-text font-semibold text-slate-700 block mb-1">Course Category</label>
                    <select name="category_id" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Course Title</label>
                <input type="text" name="title" placeholder="e.g. Advanced Border Intelligence & Surveillance" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="caption-text font-semibold text-slate-700 block mb-1">Difficulty Level</label>
                    <select name="difficulty" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate" selected>Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
                <div>
                    <label class="caption-text font-semibold text-slate-700 block mb-1">Estimated Duration (Hours)</label>
                    <input type="number" step="0.5" name="estimated_duration_hours" value="10" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                </div>
            </div>

            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Short Summary</label>
                <input type="text" name="short_description" placeholder="Brief 1-2 sentence overview for course cards" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>

            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Full Curriculum Description</label>
                <textarea name="description" rows="4" placeholder="Detailed syllabus, learning outcomes, and operational objectives..." class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('instructor.dashboard') }}" class="bg-slate-100 text-slate-700 font-medium px-5 py-2.5 rounded-lg caption-text">Cancel</a>
                <button type="submit" class="bg-nis-green text-white font-bold px-6 py-2.5 rounded-lg caption-text hover:bg-emerald-900 transition">
                    Publish Course
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
