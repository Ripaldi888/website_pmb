<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultQuiz extends Model
{
    protected $table = 'result_quizzes';
    protected $fillable = ['id_user', 'totalQuestion', 'correctAnswers', 'score','questions','resultAnswers','status'];
    protected $casts = [
        'questions' => 'array', 
        'resultAnswers' => 'array', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
