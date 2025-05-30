<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPrice extends Model
{
    use HasFactory;

    protected $table = 'master_price';
    protected $fillable = [
        'id',
        'name',
        'price',
        'unit',
        'capacity',
        'status',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
        'created_at',
        'updated_at'
    ];
}