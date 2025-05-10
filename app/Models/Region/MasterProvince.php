<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Model;

class MasterProvince extends Model
{
    protected $table = 'master_province';
    protected $fillable = ['name', 'code'];
    protected $primaryKey = 'code';
    public $incrementing = false;
    
    public function cities()
    {
        return $this->hasMany(MasterCity::class, 'province_code', 'code');
    }
}
