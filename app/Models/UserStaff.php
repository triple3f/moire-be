<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStaff extends Model
{
    use HasFactory;

    protected $table = 'user_staff';
    
    protected $fillable = [
        'id', 
        'code', 
        'user_id', 
        'company_id', 
        'department_id', 
        'status',
        'created_by_id', 
        'updated_by_id', 
        'deleted_by_id',
        'created_at',
        'updated_at',
    ];
}	
