<?php

namespace App\Events;

use App\Models\Organisation;
use App\Models\Proxy;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use App\Http\Resources\OrganisationResource;

class OrganisationStatusUpdate implements ShouldBroadcastNow
{
    use InteractsWithSockets;

    public $organisation;

    public function __construct(Organisation $organisation)
    {
        $this->organisation = $organisation;
    }

    public function broadcastOn()
    {
        return new Channel('organisations');
    }

    public function broadcastAs()
    {
        return 'organisation.updated';
    }

    public function broadcastWith()
    {
        return [
            'organisation' => (new OrganisationResource(
                $this->organisation->fresh()
            ))->resolve(),
        ];
    }
}