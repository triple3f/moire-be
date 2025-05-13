<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'content_faq';
    protected $fillable = [
        'lang',
        'answer',
        'question',
        'category',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    
    protected $casts = [
        'status' => 'integer'
    ];
    
    const STATUS_NO = 0;
    const STATUS_YES = 1;
}
