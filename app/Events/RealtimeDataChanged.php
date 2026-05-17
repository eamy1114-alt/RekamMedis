<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Broadcasting\ShouldRescue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class RealtimeDataChanged implements ShouldBroadcastNow, ShouldRescue
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @param  array<int, PrivateChannel>  $channels
     * @param  array<int, string>  $scopes
     */
    public function __construct(
        private array $channels,
        public array $scopes,
        public string $eventId = '',
    ) {
        $this->eventId = $eventId !== '' ? $eventId : (string) Str::uuid();
    }

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return $this->channels;
    }

    public function broadcastAs(): string
    {
        return 'realtime.data.changed';
    }

    /**
     * @return array{eventId: string, scopes: array<int, string>}
     */
    public function broadcastWith(): array
    {
        return [
            'eventId' => $this->eventId,
            'scopes' => $this->scopes,
        ];
    }
}
