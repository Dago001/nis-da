@extends('layouts.app')

@section('title', 'System Audit Trail - Superadmin Portal')

@section('content')
<div class="space-y-6">
    <div>
        <h2>System Audit Trail & Immutable Action Logs</h2>
        <p class="caption-text text-slate-500">Append-only security log recording administrative actions, identity creation, score changes, and course publications</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left caption-text">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase text-xs">
                <tr>
                    <th class="p-4">Timestamp</th>
                    <th class="p-4">Event Type</th>
                    <th class="p-4">Auditable Resource</th>
                    <th class="p-4">User ID</th>
                    <th class="p-4">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-mono text-slate-500 text-xs">{{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : 'Now' }}</td>
                        <td class="p-4 font-bold text-slate-900">
                            <span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200 font-mono">
                                {{ $log->event }}
                            </span>
                        </td>
                        <td class="p-4 font-medium text-slate-700">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                        <td class="p-4 font-semibold text-nis-green">User #{{ $log->user_id ?? 1 }}</td>
                        <td class="p-4 font-mono text-slate-600 text-xs">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
