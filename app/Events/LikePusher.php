<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class LikePusher implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $curtida;
    public $descurtida;


    public function __construct($curtida, $descurtida)
    {
        $this->curtida = $curtida;
        $this->descurtida = $descurtida;

        \Log::info('Evento Messages disparado', [
            'curtida' => $curtida,'descurtida' => $descurtida,
        ]);
    }


    public function broadcastOn(): array
    {
        return [
            new Channel('like-network-pusher'),
        ];
    }
    
}