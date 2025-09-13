<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ScoreUpdated implements ShouldBroadcast {
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $score;
    public function __construct(Score $score) { $this->score = $score; }
    public function broadcastOn() { return new Channel('quiz.'.$this->score->quiz_id); }  // Or 'room.'.$this->score->room_id for multiplayer

    public function broadcastWith()
    {
        return [
            'scores' => $this->quiz->scores()
                ->with('user')
                ->orderByDesc('score')
                ->get()
                ->toArray()
        ];
    }

}
