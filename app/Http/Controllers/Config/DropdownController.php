<?php

namespace App\Http\Controllers\Config;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Models\User;
use App\Models\UserLevel;
use App\Models\Region\MasterProvince;
use App\Models\Region\MasterCity;
use App\Models\Region\MasterDistrict;

class DropdownController extends Controller
{
    public function userLevel(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $levels = UserLevel::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }, function ($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'User level dropdown fetched', $levels);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch user level dropdown', $e->getMessage());
        }
    }

    public function user(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $levels = User::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }, function ($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'User dropdown fetched', $levels);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch user dropdown', $e->getMessage());
        }
    }

    public function province(Request $request)
    {
        try {
            $provinces = MasterProvince::select('code as id', 'name')
                ->when($request->search, function($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->limit(100)
                ->get();

            return ResponseHelper::jsonResponse(200, 'Province dropdown fetched', $provinces);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch province dropdown', $e->getMessage());
        }
    }

    public function city(Request $request)
    {
        try {
            $cities = MasterCity::select('code as id', 'name', 'province_code')
                ->when($request->province_code, function($query) use ($request) {
                    $query->where('province_code', $request->province_code);
                })
                ->when($request->search, function($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->limit(100)
                ->get();

            return ResponseHelper::jsonResponse(200, 'City dropdown fetched', $cities);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch city dropdown', $e->getMessage());
        }
    }

    public function district(Request $request)
    {
        try {
            $districts = MasterDistrict::select('code as id', 'name', 'city_code')
                ->when($request->city_code, function($query) use ($request) {
                    $query->where('city_code', $request->city_code);
                })
                ->when($request->search, function($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->search.'%');
                })
                ->limit(100)
                ->get();

            return ResponseHelper::jsonResponse(200, 'District dropdown fetched', $districts);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch district dropdown', $e->getMessage());
        }
    }
}
