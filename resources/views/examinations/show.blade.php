@extends('layouts.app')

@section('title', 'Examination Portal - ' . $examination->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Exam Header Banner -->
    <div class="bg-slate-900 text-white p-6 rounded-lg shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="bg-nis-gold text-nis-green text-xs font-extrabold px-2.5 py-0.5 rounded">
                    FORMAL NIS EXAMINATION
                </span>
                <span class="caption-text text-slate-300">Exam Code: {{ $examination->exam_code }}</span>
            </div>
            <h2 class="text-white mt-1">{{ $examination->title }}</h2>
            <p class="caption-text text-slate-300">Candidate: {{ $officer->full_name }} (No: {{ $officer->service_number }})</p>
        </div>

        <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 text-center min-w-[160px]">
            <span class="caption-text text-slate-400 block uppercase font-semibold text-xs">Time Remaining</span>
            <span id="exam-timer" class="text-2xl font-mono font-bold text-nis-gold">45:00</span>
        </div>
    </div>

    <!-- Exam Instructions & Questions Form -->
    <form action="{{ route('examinations.submit', ['uuid' => $examination->uuid]) }}" method="POST" class="space-y-6">
        @csrf
        
        <!-- Question 1 -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="text-slate-900">Question 1 of 3</h4>
                <span class="caption-text bg-slate-100 text-slate-700 px-2.5 py-1 rounded font-medium">5 Points</span>
            </div>
            <p class="body-text font-medium text-slate-800">
                Under Section 18 of the Immigration Act, what primary statutory authority is conferred upon an officer at an international airport border clearance post?
            </p>
            <div class="space-y-2 caption-text">
                <label class="flex items-center space-x-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                    <input type="radio" name="q1" value="A" class="text-nis-green focus:ring-nis-green" required>
                    <span>Power to inspect travel documents and examine arriving or departing passengers.</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                    <input type="radio" name="q1" value="B" class="text-nis-green focus:ring-nis-green">
                    <span>Power to issue commercial flight permits directly to international airlines.</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                    <input type="radio" name="q1" value="C" class="text-nis-green focus:ring-nis-green">
                    <span>Power to audit airport customs tariff declarations.</span>
                </label>
            </div>
        </div>

        <!-- Question 2 -->
        <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h4 class="text-slate-900">Question 2 of 3</h4>
                <span class="caption-text bg-slate-100 text-slate-700 px-2.5 py-1 rounded font-medium">5 Points</span>
            </div>
            <p class="body-text font-medium text-slate-800">
                True or False: Storing an NIS officer Service Number as a raw integer is recommended because Service Numbers contain numeric digits only.
            </p>
            <div class="space-y-2 caption-text">
                <label class="flex items-center space-x-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                    <input type="radio" name="q2" value="False" class="text-nis-green focus:ring-nis-green" required>
                    <span>False. Service Numbers must be stored as string/varchar with strict numeric validation to preserve leading zeroes (e.g. 001234).</span>
                </label>
                <label class="flex items-center space-x-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">
                    <input type="radio" name="q2" value="True" class="text-nis-green focus:ring-nis-green">
                    <span>True. Integers are always safe for numeric data.</span>
                </label>
            </div>
        </div>

        <!-- Submission Action -->
        <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 flex justify-between items-center">
            <div class="flex items-center space-x-2 text-xs text-slate-500">
                <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
                <span>Auto-save active • All answers synchronized to secure server</span>
            </div>
            <button type="submit" class="bg-nis-green hover:bg-emerald-900 text-white font-medium px-6 py-2.5 rounded shadow-md transition caption-text">
                Submit Examination
            </button>
        </div>
    </form>
</div>

<script>
    // Simple countdown timer script
    let totalSeconds = 45 * 60;
    const timerDisplay = document.getElementById('exam-timer');

    setInterval(() => {
        if (totalSeconds <= 0) return;
        totalSeconds--;
        const mins = Math.floor(totalSeconds / 60).toString().padStart(2, '0');
        const secs = (totalSeconds % 60).toString().padStart(2, '0');
        timerDisplay.textContent = `${mins}:${secs}`;
    }, 1000);
</script>
@endsection
