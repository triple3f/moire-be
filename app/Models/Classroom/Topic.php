<?php

namespace App\Models\Classroom;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_topic';
    protected $fillable = [
        'class_id',
        'instructor_id',
        'title',
        'description',
        'attachment',
        'link',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];


    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class, 'instructor_id');
    }
}