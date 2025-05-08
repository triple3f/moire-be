<?php

namespace App\Models\Classroom;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $table = 'master_student';
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
        'bio',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}