<?php

namespace App\Custom;

use App\Custom\Actions\SendInactivityWarningEmail;
use App\Custom\TicketTypes\SolicitareLocDeParcareTicketType;
use App\Custom\Triggers\CommandTrigger;
use App\Custom\Triggers\EventTrigger;
use DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;

class TicketTypeServiceProvider extends ServiceProvider
{
    protected array $ticketTypes = [
        SolicitareLocDeParcareTicketType::class
    ];

    public function register()
    {
        //
    }

    public function boot()
    {
        $this->app->booted(function () {
            foreach ($this->ticketTypes as $ticketType) {
                foreach ($ticketType::workflows() as $workflow) {
                    if ($workflow->triggerClass === CommandTrigger::class) {
                        Schedule::call($workflow->action)->when($workflow->allConditionsPassed());
                    }

                    if ($workflow->triggerClass === EventTrigger::class) {
                        Event::listen($workflow->triggerParams['event'], function () use ($workflow) {
                            if ($workflow->allConditionsPassed()) {
                                call_user_func($workflow->action);
                            }
                        });
                    }
                }
            }

        });
    }
}
