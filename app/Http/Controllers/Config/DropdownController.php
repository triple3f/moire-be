<?php

namespace App\Http\Controllers\Config;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Models\UserLevel;

class DropdownController extends Controller
{
    public function userLevel(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $levels = UserLevel::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function($query, $search) {
                    $query->where('name', 'like', '%'.$search.'%');
                }, function($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'User level dropdown fetched', $levels);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch user level dropdown', $e->getMessage());
        }
    }
}
