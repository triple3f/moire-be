<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterIcons extends Model
{
    use HasFactory;

    protected $table = 'master_icons';
    protected $fillable = [
        'id',
        'name',
        'code',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
