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
}
