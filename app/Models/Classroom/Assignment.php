<?php

namespace App\Models\Classroom;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;

    protected $table = 'master_assignment';
    protected $fillable = [
        'title',
        'description',
        'topic_id',
        'due_date',
        'max_score',
        'status',
        'attachment_url',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    protected $casts = [
        'due_date' => 'datetime'
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function studentPerformances()
    {
        return $this->hasMany(StudentPerformance::class, 'assignment_id');
    }
}