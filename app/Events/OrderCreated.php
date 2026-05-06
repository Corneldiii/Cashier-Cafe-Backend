<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderCreated implements ShouldBroadcastNow // Tambahkan implements ini
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order; // Data pesanan yang mau dikirim

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function broadcastOn(): array
    {
        // Kita pakai Channel Publik dulu biar gampang ngetesnya
        return [
            new Channel('kitchen-channel'),
        ];
    }
}
