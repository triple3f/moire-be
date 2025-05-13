<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'content_testimon';
    protected $fillable = [
        'user_name',
        'user_title',
        'user_image',
        'company_name',
        'company_image',
        'testimon',
        'rating',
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
