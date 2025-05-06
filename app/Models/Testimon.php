<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimon extends Model
{
    use HasFactory;

    protected $table = 'testimon';
    protected $fillable = [
        'id',
        'user_name',
        'user_title',
        'user_image',
        'company_name',
        'company_image',
        'testimon',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];

}