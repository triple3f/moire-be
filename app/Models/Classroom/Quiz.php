<?php

namespace App\Models\Classroom;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quiz extends Model
{
    use SoftDeletes;

    protected $table = 'master_quiz';
    protected $fillable = [
        'title',
        'description',
        'topic_id',
        'duration',
        'passing_grade',
        'max_attempts',
        'start_time',
        'end_time',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function studentPerformances()
    {
        return $this->hasMany(StudentPerformance::class, 'quiz_id');
    }
}