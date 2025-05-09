<?php

namespace App\Models\Classroom;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    use SoftDeletes;

    protected $table = 'master_certificate';
    
    protected $fillable = [
        'title',
        'description',
        'file_url',
        'student_id',
        'issued_by',
        'issued_date',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    
    protected $hidden = ['student', 'issuer', 'created_at', 'updated_at', 'deleted_at', 'deleted_by_id', 'updated_by_id'];
    
    protected $appends = ['student_name', 'issued_name'];

    public function getStudentNameAttribute()
    {
        return $this->student?->name;
    }

    public function getIssuedNameAttribute()
    {
        return $this->issuer?->name;
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function issuer()
    {
        return $this->belongsTo(Instructor::class, 'issued_by');
    }
}