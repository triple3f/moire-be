<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterImages extends Model
{
    use HasFactory;

    protected $table = 'master_images';
    protected $fillable = [
        'id',
        'image',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
