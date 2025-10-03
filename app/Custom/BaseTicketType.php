<?php

namespace App\Custom;

abstract class BaseTicketType
{
    /**
     * Defines all the workflow rules for this ticket type.
     *
     * @return \App\Custom\WorkflowRule[]
     */
    abstract public static function workflows(): array;
}
