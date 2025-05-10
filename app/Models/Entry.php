<?php

namespace App\Models;

use App\Models\Region\MasterProvince;
use App\Models\Region\MasterCity;
use App\Models\Region\MasterDistrict;
use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'province_id',
        'city_id',
        'district_id',
        'address',
        'status',
        'toren_size',
        'duration'
    ];

    protected $casts = [
        'status' => 'integer'
    ];

    // Status constants
    const STATUS_UNPROCESS = 0;
    const STATUS_PROCESS = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_UNCOMPLETED = 3;

    public function province()
    {
        return $this->belongsTo(MasterProvince::class, 'province_code', 'code');
    }

    public function city()
    {
        return $this->belongsTo(MasterCity::class, 'city_code', 'code');
    }

    public function district()
    {
        return $this->belongsTo(MasterDistrict::class, 'district_code', 'code');
    }
}