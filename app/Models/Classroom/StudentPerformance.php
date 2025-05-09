<?php

namespace App\Models\Classroom;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentPerformance extends Model
{
    use SoftDeletes;

    protected $table = 'master_student_performance';
    protected $fillable = [
        'student_id',
        'quiz_id',
        'assignment_id',
        'score',
        'status',
        'submitted_at',
        'graded_at',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }
}