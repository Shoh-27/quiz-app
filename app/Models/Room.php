<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model {
    protected static function booted() {
        static::creating(function ($room) {
            $room->room_code = Str::random(6);  // Auto-generate code
        });
    }
    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function scores() { return $this->hasMany(Score::class); }
}
