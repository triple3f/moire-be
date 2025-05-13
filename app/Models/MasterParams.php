<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterParams extends Model
{
    use HasFactory;

    protected $table = 'master_params';
    protected $fillable = [
        'id',
        'lang',
        'param',
        'image',
        'value',
        'description',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
