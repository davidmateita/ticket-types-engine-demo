<?php

namespace App\Custom;

use App\Custom\Contracts\WorkflowTrigger;

class WorkflowRule
{
    public function __construct(
        public string $triggerClass,
        public array $triggerParams,
        public array $conditions,
        public string $action
    ) {}

    public function allConditionsPassed(): bool
    {
        foreach ($this->conditions as $condition) {
            if (! $condition->passes()) {
                return false;
            }
        }

        return true;
    }
}
