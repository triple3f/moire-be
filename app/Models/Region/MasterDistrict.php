<?php

namespace App\Models\Region;

use Illuminate\Database\Eloquent\Model;

class MasterDistrict extends Model
{
    protected $table = 'master_district';
    protected $fillable = ['name', 'code', 'city_code'];
    protected $primaryKey = 'code';
    public $incrementing = false;
    
    public function city()
    {
        return $this->belongsTo(MasterCity::class, 'city_code', 'code');
    }
}

// 2	code	varchar(100)	utf8mb4	utf8mb4_0900_ai_ci	NO	NULL			
// 3	name	varchar(100)	utf8mb4	utf8mb4_0900_ai_ci	NO	NULL			
// 4	city_code	varchar(10)	utf8mb4	utf8mb4_0900_ai_ci	NO	NULL		master_city(code)