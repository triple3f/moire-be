<?php

namespace App\Models\Classroom;

use App\Models\Classroom\Topic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use SoftDeletes;

    protected $table = 'master_lesson';
    protected $fillable = [
        'topic_id',
        'title', 
        'description',
        'attachment',
        'link',
        'image',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }
}