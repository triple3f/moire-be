<?php

namespace App\Models\Classroom;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $table = 'master_class';
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    protected $dates = [
        'start_date',
        'end_date',
        'deleted_at'
    ];
}
