@extends('layouts.app')

@section('title', 'Examination Grading Queue - Examiner Portal')

@section('content')
<div class="space-y-6">
    <div>
        <h2>Examiner Candidate Grading Queue</h2>
        <p class="caption-text text-slate-500">Review candidate officer exam attempts, essay responses, and score approvals</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left caption-text">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase text-xs">
                <tr>
                    <th class="p-4">Submission Timestamp</th>
                    <th class="p-4">Candidate Officer</th>
                    <th class="p-4">Examination</th>
                    <th class="p-4">Auto-Graded Score</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attempts as $attempt)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-mono text-slate-500 text-xs">{{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y, H:i') : 'In Progress' }}</td>
                        <td class="p-4 font-bold text-slate-900">{{ $attempt->officer->full_name ?? 'Officer' }} ({{ $attempt->officer->service_number ?? '12345' }})</td>
                        <td class="p-4 font-semibold text-nis-green">{{ $attempt->examination->title ?? 'Formal Exam' }}</td>
                        <td class="p-4 font-extrabold text-slate-800">{{ number_format($attempt->score ?? 0, 1) }}%</td>
                        <td class="p-4">
                            <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-0.5 rounded font-bold">
                                Awaiting Review
                            </span>
                        </td>
                        <td class="p-4">
                            <button class="bg-nis-green text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-emerald-900 transition">
                                Review & Finalize
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            No candidate examination attempts currently pending manual evaluation.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
