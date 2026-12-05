@extends('layouts.app')

@section('title', 'Officer Management - Superadmin Portal')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2>Officer Personnel Directory</h2>
            <p class="caption-text text-slate-500">Service Number identity management and rank training engine onboarding</p>
        </div>
        <a href="#onboard-modal" onclick="document.getElementById('onboard-modal').classList.toggle('hidden')" class="bg-nis-green text-white font-semibold px-4 py-2 rounded-lg caption-text hover:bg-emerald-900 transition">
            + Onboard New Officer
        </a>
    </div>

    <!-- Onboard Modal Form -->
    <div id="onboard-modal" class="bg-white p-6 rounded-xl border border-slate-200 shadow-md space-y-4">
        <h4 class="text-slate-900 border-b border-slate-100 pb-2">Onboard Officer (Numeric Service Number Validation)</h4>
        <form action="{{ route('admin.officers.create') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Service Number (Numbers Only)</label>
                <input type="text" name="service_number" placeholder="e.g. 009988" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">First Name</label>
                <input type="text" name="first_name" placeholder="First Name" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Surname</label>
                <input type="text" name="surname" placeholder="Surname" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Rank</label>
                <select name="rank_id" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
                    @foreach($ranks as $rank)
                        <option value="{{ $rank->id }}">{{ $rank->name }} ({{ $rank->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Department</label>
                <select name="department_id" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text">
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="caption-text font-semibold text-slate-700 block mb-1">Email Address</label>
                <input type="email" name="email" placeholder="officer@nis-da.gov.ng" class="w-full border border-slate-300 p-2.5 rounded-lg caption-text" required>
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button type="submit" class="bg-nis-green text-white font-bold px-6 py-2.5 rounded-lg caption-text hover:bg-emerald-900 transition">
                    Save & Evaluate Training Rules
                </button>
            </div>
        </form>
    </div>

    <!-- Officers Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left caption-text">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase text-xs">
                <tr>
                    <th class="p-4">Service Number</th>
                    <th class="p-4">Full Name</th>
                    <th class="p-4">Rank</th>
                    <th class="p-4">Department</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($officers as $officer)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-mono font-bold text-slate-900">{{ $officer->service_number }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $officer->full_name }}</td>
                        <td class="p-4 text-slate-700">{{ $officer->rank->name ?? 'NIS Officer' }}</td>
                        <td class="p-4 text-slate-600">{{ $officer->department->name ?? 'Border Management' }}</td>
                        <td class="p-4">
                            <span class="bg-emerald-100 text-emerald-800 text-xs px-3 py-1 rounded-full font-extrabold">
                                {{ ucfirst($officer->compliance_status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
