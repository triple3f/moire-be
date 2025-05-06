<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Companies extends Model
{
    use HasFactory;

    protected $table = 'companies';
    protected $fillable = [
        'id',
        'summary',
        'website',
        'address',
        'selected_api',
        'account_number',
        'name',
        'regulator',
        'email',
        'phone',
        'slug',
        'permission',
        'history',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}
