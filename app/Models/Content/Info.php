<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Info extends Model
{
    protected $table = 'content_info';
    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'category',
        'image',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    
    protected $casts = [
        'status' => 'integer'
    ];
    
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
}
