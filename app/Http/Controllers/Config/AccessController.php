<?php

namespace App\Http\Controllers\Config;

use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\UserAccess;
use App\Models\UserMenus;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use App\Helpers\ResponseHelper;
use App\Models\User;

class AccessController extends Controller
{
    public function access(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $menu_slug = '/' . $request->slug;
            $menu = UserMenus::where('url', $menu_slug)->firstOrFail();
            $user = User::find(auth()->id());

            $access = UserAccess::with(['permission', 'level'])
                ->whereHas('level', fn($q) => $q->where('id', $user->level_id))
                ->whereHas('permission.menu', fn($q) => $q->where('id', $menu->id))
                ->get();

            // Default permissions dengan nilai false
            $defaultPermissions = [
                'access' => false,
                'create' => false,
                'update' => false,
                'delete' => false
            ];

            if ($access->isEmpty()) {
                return ResponseHelper::jsonResponse(200, 'Access retrieved', $defaultPermissions);
            }

            $formattedAccess = $access->pluck('status', 'permission.params')
                ->map(function ($value) {
                    return (bool)$value;
                })
                ->toArray();

            // Gabungkan permissions yang ada dengan default permissions
            $finalAccess = array_merge($defaultPermissions, $formattedAccess);

            return ResponseHelper::jsonResponse(200, 'Access retrieved', $finalAccess);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ResponseHelper::jsonResponse(404, 'Menu not found');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch access');
        }
    }

    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            $query = UserAccess::select('id', 'level_id', 'permission_id', 'status', 'created_at')
                ->with(['level:id,name', 'permission:id,name']);

            $result = FilterHelper::filterAndPaginate($query, $request);
            return ResponseHelper::jsonResponse(200, 'Access list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch access list', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $access = UserAccess::whereNull('deleted_by_id')
                ->where('id', $id)
                ->with(['level:id,name', 'permission:id,params,menu_id'])
                ->first();

            if (!$access) {
                return ResponseHelper::jsonResponse(404, 'Access not found', null);
            }

            return ResponseHelper::jsonResponse(200, 'Access fetched successfully', [
                'id' => $access->id,
                'level_id' => $access->level_id,
                'level_name' => $access->level->name,
                'permission_id' => $access->permission_id,
                'permission_type' => $access->permission->params,
                'menu_id' => $access->permission->menu_id,
                'status' => (bool)$access->status,
                'created_at' => $access->created_at
            ]);

        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch access', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'level_id' => 'required|exists:user_levels,id',
                'permission_id' => 'required|exists:user_permissions,id',
                'status' => 'required|boolean'
            ]);

            $access = UserAccess::create($validated);

            return ResponseHelper::jsonResponse(201, 'Access created successfully', $access);
        } catch (ValidationException $e) {
            $flattenedErrors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $flattenedErrors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create access', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $access = UserAccess::whereNull('deleted_by_id')->where('id', $id)->first();
            if (!$access) {
                return ResponseHelper::jsonResponse(404, 'Access not found', null);
            }

            $validated = $request->validate([
                'status' => 'sometimes|required|boolean',
                'level_id' => 'sometimes|required|exists:user_levels,id',
                'permission_id' => 'sometimes|required|exists:user_permissions,id'
            ]);

            $access->update($validated);

            return ResponseHelper::jsonResponse(200, 'Access updated successfully', $access);
        } catch (ValidationException $e) {
            $flattenedErrors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $flattenedErrors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update access', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $access = UserAccess::whereNull('deleted_by_id')->where('id', $id)->first();
            if (!$access) {
                return ResponseHelper::jsonResponse(404, 'Access not found', null);
            }

            $access->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Access deleted successfully', null);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete access', $e->getMessage());
        }
    }
}
