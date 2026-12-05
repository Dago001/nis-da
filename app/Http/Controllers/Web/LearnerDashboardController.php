<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;
use App\Models\Officer;
use Illuminate\Http\Request;

class LearnerDashboardController extends Controller
{
    public function index(Request $request)
    {
        // For development/demo purposes, select test officer 12345
        $officer = Officer::with(['rank', 'department', 'formation', 'assignments.course.primaryInstructor', 'certificates'])
            ->where('service_number', '12345')
            ->firstOrFail();

        $requiredAssignments = CourseAssignment::with('course.primaryInstructor')
            ->where('officer_id', $officer->id)
            ->where('requirement_type', 'mandatory')
            ->orderBy('due_date', 'asc')
            ->get();

        $completedAssignments = CourseAssignment::where('officer_id', $officer->id)
            ->where('status', 'completed')
            ->count();

        $totalAssignments = $requiredAssignments->count();
        $compliancePercentage = $totalAssignments > 0
            ? round(($completedAssignments / $totalAssignments) * 100)
            : 100;

        return view('dashboard.learner', [
            'officer' => $officer,
            'requiredAssignments' => $requiredAssignments,
            'completedCount' => $completedAssignments,
            'totalCount' => $totalAssignments,
            'compliancePercentage' => $compliancePercentage,
        ]);
    }
}
