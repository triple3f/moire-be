<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterFaq extends Model
{
    use HasFactory;

    protected $table = 'master_faq';
    protected $fillable = [
        'id',
        'lang',
        'answer',
        'question',
        'category',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
