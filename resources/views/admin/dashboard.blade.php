@extends('layouts.app')

@section('title', 'Superadmin Management Portal - NIS Digital Academy')

@section('content')
<div class="space-y-6">
    <!-- Admin Portal Header -->
    <div class="bg-slate-900 text-white rounded-xl p-6 shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="bg-nis-gold text-nis-green text-xs font-extrabold px-2.5 py-0.5 rounded">
                    SUPERADMIN PORTAL
                </span>
                <span class="caption-text text-slate-300">Nigeria Immigration Service</span>
            </div>
            <h2 class="text-white mt-1">Institutional Governance & System Administration</h2>
        </div>

        <div class="flex space-x-3">
            <a href="{{ route('admin.officers') }}" class="bg-nis-green hover:bg-emerald-900 text-white caption-text font-semibold px-4 py-2.5 rounded-lg transition shadow">
                + Onboard Officer
            </a>
            <a href="{{ route('admin.training-rules') }}" class="bg-slate-800 hover:bg-slate-700 text-nis-gold border border-nis-gold caption-text font-semibold px-4 py-2.5 rounded-lg transition">
                Training Rules Matrix
            </a>
        </div>
    </div>

    <!-- Admin Metric Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Total Officers</span>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalOfficers }}</div>
            <span class="text-xs text-emerald-600 font-semibold">Active Personnel</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Published Courses</span>
            <div class="text-2xl font-extrabold text-nis-green">{{ $publishedCourses }}</div>
            <span class="text-xs text-slate-500">of {{ $totalCourses }} Total</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Valid Certificates</span>
            <div class="text-2xl font-extrabold text-amber-600">{{ $totalCertificates }}</div>
            <span class="text-xs text-slate-500">Digitally Verified</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Active Exams</span>
            <div class="text-2xl font-extrabold text-blue-600">{{ $activeExams }}</div>
            <span class="text-xs text-slate-500">Live Portals</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
            <span class="caption-text text-slate-500 font-medium">Compliance Rate</span>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $overallCompliance }}%</div>
            <span class="text-xs text-emerald-700 font-semibold">Institutional Status</span>
        </div>
    </div>

    <!-- Management Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Officers Onboarded -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="text-slate-900">Recently Onboarded Officers</h4>
                <a href="{{ route('admin.officers') }}" class="caption-text text-nis-green font-semibold hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left caption-text">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 uppercase text-xs">
                            <th class="py-2">Service No</th>
                            <th class="py-2">Name</th>
                            <th class="py-2">Rank</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOfficers as $officer)
                            <tr>
                                <td class="py-2.5 font-mono font-bold text-slate-900">{{ $officer->service_number }}</td>
                                <td class="py-2.5 font-medium text-slate-800">{{ $officer->full_name }}</td>
                                <td class="py-2.5 text-slate-600">{{ $officer->rank->code ?? 'ASI' }}</td>
                                <td class="py-2.5">
                                    <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded font-bold">
                                        {{ ucfirst($officer->compliance_status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Audit Trail -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="text-slate-900">System Audit Trail</h4>
                <a href="{{ route('admin.audit-logs') }}" class="caption-text text-nis-green font-semibold hover:underline">View Full Trail</a>
            </div>

            <div class="space-y-3">
                @foreach($recentAuditLogs as $log)
                    <div class="p-3 bg-slate-50 rounded-lg border border-slate-100 text-xs space-y-1">
                        <div class="flex justify-between font-semibold text-slate-800">
                            <span>{{ $log->event }}</span>
                            <span class="text-slate-400 font-mono">{{ $log->created_at ? $log->created_at->diffForHumans() : 'Now' }}</span>
                        </div>
                        <p class="text-slate-600">Action performed by User ID #{{ $log->user_id ?? 1 }} from IP {{ $log->ip_address ?? '127.0.0.1' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
