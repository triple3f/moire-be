<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'content_service';
    protected $fillable = [
        'title',
        'subtitle',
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
