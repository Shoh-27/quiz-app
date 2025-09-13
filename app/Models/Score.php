<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model {
    protected $fillable = [
        'user_id',
        'quiz_id',
        'room_id',
        'score',
    ];
    public function user() { return $this->belongsTo(User::class); }
    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function room() { return $this->belongsTo(Room::class); }
}
