<?php

namespace App\Domain\Training\Engine;

use App\Models\Officer;
use App\Models\TrainingRequirementRule;

class RequirementRuleMatcher
{
    /**
     * Determines if a training requirement rule applies to a specific officer.
     */
    public function matches(Officer $officer, TrainingRequirementRule $rule): bool
    {
        if ($rule->status !== 'active') {
            return false;
        }

        // Rank Check (If rule specifies rank_id, officer must match)
        if ($rule->rank_id !== null && $rule->rank_id !== $officer->rank_id) {
            return false;
        }

        // Department Check
        if ($rule->department_id !== null && $rule->department_id !== $officer->department_id) {
            return false;
        }

        // Formation Check
        if ($rule->formation_id !== null && $rule->formation_id !== $officer->formation_id) {
            return false;
        }

        // Command Check
        if ($rule->command_id !== null && $rule->command_id !== $officer->command_id) {
            return false;
        }

        return true;
    }
}
