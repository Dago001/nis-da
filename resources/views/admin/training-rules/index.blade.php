@extends('layouts.app')

@section('title', 'Training Requirement Engine Rules - Superadmin Portal')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2>Rank-to-Course Training Requirement Matrix</h2>
            <p class="caption-text text-slate-500">Configure institutional course assignment rules by rank, department, and cycle</p>
        </div>
    </div>

    <!-- Create Rule Form -->
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-md space-y-4">
        <h4 class="text-slate-900 border-b border-slate-100 pb-2">Add New Training Requirement Rule</h4>
        <form action="{{ route('admin.training-rules.create') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div class="md:col-span-2">
                <label class="caption-text font-semibold text-slate-700 block mb-1">Rule Title</label>
                <input type="text" name="title" placeholder="e.g. Mandatory Cybersecurity Briefing" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Target Rank</label>
                <select name="rank_id" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text">
                    <option value="">All Ranks (General Requirement)</option>
                    @foreach($ranks as $rank)
                        <option value="{{ $rank->id }}">{{ $rank->name }} ({{ $rank->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Course</label>
                <select name="course_id" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Requirement Type</label>
                <select name="requirement_type" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                    <option value="mandatory">Mandatory</option>
                    <option value="optional">Optional</option>
                    <option value="recommended">Recommended</option>
                </select>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Due Days After Onboarding</label>
                <input type="number" name="due_days_after_assignment" value="30" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="w-full bg-nis-green text-white font-bold py-2.5 rounded-lg caption-text hover:bg-emerald-900 transition">
                    Create & Activate Rule
                </button>
            </div>
        </form>
    </div>

    <!-- Active Rules Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left caption-text">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase text-xs">
                <tr>
                    <th class="p-4">Rule Title</th>
                    <th class="p-4">Target Rank</th>
                    <th class="p-4">Associated Course</th>
                    <th class="p-4">Type</th>
                    <th class="p-4">Due Window</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rules as $rule)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-bold text-slate-900">{{ $rule->title }}</td>
                        <td class="p-4 text-slate-700 font-medium">{{ $rule->rank->name ?? 'All NIS Personnel' }}</td>
                        <td class="p-4 font-semibold text-nis-green">{{ $rule->course->title }}</td>
                        <td class="p-4">
                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-0.5 rounded font-bold">
                                {{ ucfirst($rule->requirement_type) }}
                            </span>
                        </td>
                        <td class="p-4 text-slate-600 font-mono">{{ $rule->due_days_after_assignment }} Days</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
