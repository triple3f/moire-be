<?php

namespace App\Models\Classroom;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;

    protected $table = 'master_announcement';
    protected $fillable = [
        'title',
        'content',
        'class_id',
        'status',
        'published_at',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    protected $casts = [
        'published_at' => 'datetime'
    ];

    protected $appends = ['class_name'];
    protected $hidden = [ 'class', 'updated_at', 'deleted_at' ];

    public function getClassNameAttribute()
    {
        return $this->class->name ?? null;
    }

    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
}