<?php

namespace App\Listeners;

use App\Events\ChangeStatus;
use App\Events\OrganisationStatusUpdate;

class SendOrganisationStatus
{
    public function handle(ChangeStatus $event): void
    {
        broadcast(
            new OrganisationStatusUpdate($event->organisation->fresh())
        );
    }
}