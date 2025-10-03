<?php

namespace App\Custom\TicketTypes;

use App\Custom\BaseTicketType;
use App\Custom\Events\TicketStatusUpdate;
use App\Custom\Triggers;
use App\Custom\Conditions;
use App\Custom\Actions;
use App\Custom\WorkflowRule;

final class SolicitareLocDeParcareTicketType extends BaseTicketType
{

    public static function workflows(): array
    {
        return [
            // Event Rule
            new WorkflowRule(
                triggerClass: Triggers\EventTrigger::class,
                triggerParams: ['event' => TicketStatusUpdate::class],
                conditions: [Conditions\IsNewTicketCondition::class],
                action: Actions\AssignToDefaultTeam::class
            ),


            // Manual Rule
//            new WorkflowRule(
//                triggerClass: Triggers\ManualTrigger::class,
//                triggerParams: ['slug' => 'submit-application'],
//                conditions: [
//                    Conditions\IsNewTicketCondition::class,
//                    Conditions\IsHighPriorityTicketCondition::class
//                ],
//                action: Actions\NotifyDefaultDepartment::class
//            ),

            // Scheduled Rule
            new WorkflowRule(
                triggerClass: Triggers\CommandTrigger::class,
                triggerParams: [
                    'daily' => null,
                    'timezone' => 'Europe/Bucharest',
                    'at' => '00:00',
                ],
                conditions: [Conditions\HasBeenInactiveForThreeDays::class],
                action: Actions\SendInactivityWarningEmail::class
            ),
        ];
    }
}
