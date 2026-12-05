<?php

namespace App\Domain\Training\Engine;

use App\Models\CourseAssignment;
use App\Models\Officer;
use App\Models\TrainingRequirementRule;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RankTrainingAssignmentEngine
{
    public function __construct(
        private readonly RequirementRuleMatcher $matcher
    ) {}

    /**
     * Evaluates all active training rules for the given officer and assigns courses.
     * Preserves existing assignments and completed historical records.
     *
     * @return CourseAssignment[] Array of newly created assignments
     */
    public function evaluateAndAssign(Officer $officer, string $assignmentSource = 'rank_rule'): array
    {
        $rules = TrainingRequirementRule::where('status', 'active')->get();
        $assigned = [];

        foreach ($rules as $rule) {
            if (!$this->matcher->matches($officer, $rule)) {
                continue;
            }

            // Check if course is already assigned to this officer
            $existing = CourseAssignment::where('officer_id', $officer->id)
                ->where('course_id', $rule->course_id)
                ->first();

            if ($existing) {
                // Course already assigned or completed; preserve historical record
                continue;
            }

            $dueDate = $rule->due_days_after_assignment
                ? Carbon::now()->addDays($rule->due_days_after_assignment)
                : null;

            $assignment = CourseAssignment::create([
                'uuid' => (string) Str::uuid(),
                'officer_id' => $officer->id,
                'course_id' => $rule->course_id,
                'training_requirement_rule_id' => $rule->id,
                'assignment_source' => $assignmentSource,
                'requirement_type' => $rule->requirement_type,
                'assigned_at' => Carbon::now(),
                'due_date' => $dueDate,
                'status' => 'not_started',
            ]);

            $assigned[] = $assignment;
        }

        return $assigned;
    }
}
