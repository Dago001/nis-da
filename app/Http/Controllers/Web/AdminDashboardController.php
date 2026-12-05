<?php

namespace App\Http\Controllers\Web;

use App\Domain\Officer\ValueObjects\ServiceNumber;
use App\Domain\Training\Engine\RankTrainingAssignmentEngine;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseAssignment;
use App\Models\Examination;
use App\Models\Officer;
use App\Models\OrganizationalUnit;
use App\Models\Rank;
use App\Models\Role;
use App\Models\TrainingRequirementRule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOfficers = Officer::count();
        $totalCourses = Course::count();
        $publishedCourses = Course::where('status', 'published')->count();
        $totalCertificates = Certificate::where('status', 'valid')->count();
        $activeExams = Examination::where('status', 'active')->count();

        $totalAssignments = CourseAssignment::count();
        $completedAssignments = CourseAssignment::where('status', 'completed')->count();
        $overallCompliance = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100) : 100;

        $recentOfficers = Officer::with(['rank', 'department'])->latest()->take(5)->get();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(5)->get();
        $trainingRules = TrainingRequirementRule::with(['rank', 'course'])->latest()->take(5)->get();

        return view('admin.dashboard', [
            'totalOfficers' => $totalOfficers,
            'totalCourses' => $totalCourses,
            'publishedCourses' => $publishedCourses,
            'totalCertificates' => $totalCertificates,
            'activeExams' => $activeExams,
            'overallCompliance' => $overallCompliance,
            'recentOfficers' => $recentOfficers,
            'recentAuditLogs' => $recentAuditLogs,
            'trainingRules' => $trainingRules,
        ]);
    }

    public function officers()
    {
        $officers = Officer::with(['rank', 'department', 'zone'])->paginate(15);
        $ranks = Rank::orderBy('level', 'asc')->get();
        $departments = OrganizationalUnit::where('type', 'department')->get();

        return view('admin.officers.index', [
            'officers' => $officers,
            'ranks' => $ranks,
            'departments' => $departments,
        ]);
    }

    public function createOfficer(Request $request, RankTrainingAssignmentEngine $engine)
    {
        $validated = $request->validate([
            'service_number' => ['required', 'string'],
            'first_name' => ['required', 'string', 'max:100'],
            'surname' => ['required', 'string', 'max:100'],
            'rank_id' => ['required', 'integer', 'exists:ranks,id'],
            'department_id' => ['nullable', 'integer', 'exists:organizational_units,id'],
            'email' => ['required', 'email', 'unique:users,email'],
        ]);

        $serviceNumber = new ServiceNumber($validated['service_number']);

        DB::transaction(function () use ($validated, $serviceNumber, $engine) {
            $user = User::create([
                'uuid' => (string) Str::uuid(),
                'email' => $validated['email'],
                'password' => Hash::make('Officer@2026!'),
                'status' => 'active',
            ]);

            $officer = Officer::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => $user->id,
                'service_number' => $serviceNumber->getValue(),
                'first_name' => $validated['first_name'],
                'surname' => $validated['surname'],
                'rank_id' => $validated['rank_id'],
                'department_id' => $validated['department_id'] ?? null,
                'onboarding_source' => 'manual_admin',
                'compliance_status' => 'compliant',
            ]);

            // Auto-assign mandatory rank courses
            $engine->evaluateAndAssign($officer, 'rank_rule');

            AuditLog::create([
                'uuid' => (string) Str::uuid(),
                'user_id' => 1,
                'event' => 'officer.onboarded',
                'auditable_type' => Officer::class,
                'auditable_id' => $officer->id,
                'new_values' => ['service_number' => $officer->service_number, 'name' => $officer->full_name],
                'ip_address' => request()->ip(),
            ]);
        });

        return redirect()->route('admin.officers')->with('success', 'Officer onboarded successfully with rank training rules evaluated.');
    }

    public function trainingRules()
    {
        $rules = TrainingRequirementRule::with(['rank', 'department', 'course'])->paginate(15);
        $ranks = Rank::orderBy('level', 'asc')->get();
        $courses = Course::where('status', 'published')->get();

        return view('admin.training-rules.index', [
            'rules' => $rules,
            'ranks' => $ranks,
            'courses' => $courses,
        ]);
    }

    public function createTrainingRule(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'rank_id' => ['nullable', 'integer', 'exists:ranks,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'requirement_type' => ['required', 'string', 'in:mandatory,optional,recommended'],
            'due_days_after_assignment' => ['required', 'integer', 'min:1'],
        ]);

        TrainingRequirementRule::create([
            'uuid' => (string) Str::uuid(),
            'title' => $validated['title'],
            'rank_id' => $validated['rank_id'] ?? null,
            'course_id' => $validated['course_id'],
            'requirement_type' => $validated['requirement_type'],
            'due_days_after_assignment' => $validated['due_days_after_assignment'],
            'status' => 'active',
            'created_by_user_id' => 1,
        ]);

        return redirect()->route('admin.training-rules')->with('success', 'Training requirement rule created successfully.');
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')->latest()->paginate(20);
        return view('admin.audit-logs.index', ['logs' => $logs]);
    }
}
