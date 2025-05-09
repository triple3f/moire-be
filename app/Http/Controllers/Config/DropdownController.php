<?php

namespace App\Http\Controllers\Config;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Models\Classroom\Classes;
use App\Models\Classroom\Instructor;
use App\Models\Classroom\Student;
use App\Models\User;
use App\Models\UserLevel;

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

    public function class(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $classes = Classes::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }, function ($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'Class dropdown fetched', $classes);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch class dropdown', $e->getMessage());
        }
    }

    public function instructor(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $instructors = Instructor::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }, function ($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'Instructor dropdown fetched', $instructors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch instructor dropdown', $e->getMessage());
        }
    }

    public function student(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $students = Student::select('id', 'name')
                ->whereNull('deleted_by_id')
                ->when($request->query('search'), function ($query, $search) {
                    $query->where('name', 'like', '%' . $search . '%');
                }, function ($query) {
                    $query->limit(10);
                })
                ->orderBy('name')
                ->get();

            return ResponseHelper::jsonResponse(200, 'Students dropdown fetched', $students);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch student dropdown', $e->getMessage());
        }
    }
}
