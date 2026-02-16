<?php

namespace App\Events;

use App\Models\KrathongPost;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use DB;

class newKrathongPost implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(KrathongPost $post)
    {
        //
        $this->post = $post;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('new-krathong-post'),
        ];
    }

    public function broadcastWith(){
        return [
            'krathong'=>[
                'id'=>$this->post->id,
                'img'=>$this->post->krathong->img,
                'wish'=>$this->post->message,
                'counts'=>KrathongPost::select('krathong_id',DB::raw('count(*)as total'))
                ->groupBy('krathong_id')->pluck('total','krathong_id')
            ]
            ];
    }
    public function broadcastAs(){
        return'newKrathongPost';
    }
}
