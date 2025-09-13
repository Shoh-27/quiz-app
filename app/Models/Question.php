<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model {

    protected $fillable = ['question_text' , 'options' , 'correct_answer' , 'time_limit'];
    protected $casts = ['options' => 'array'];
    public function quiz() { return $this->belongsTo(Quiz::class); }
}
