<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Model;

class MasterCity extends Model
{
    protected $table = 'master_city';
    protected $fillable = ['name', 'code', 'province_code'];
    protected $primaryKey = 'code';
    public $incrementing = false;
    
    public function province()
    {
        return $this->belongsTo(MasterProvince::class, 'province_code', 'code');
    }
    
    public function districts()
    {
        return $this->hasMany(MasterDistrict::class, 'city_code', 'code');
    }
}
