<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterBanner extends Model
{
    use HasFactory;

    protected $table = 'master_banners';
    protected $fillable = [
        'id',
        'lang',
        'sort',
        'name',
        'image',
        'description',
        'path',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
