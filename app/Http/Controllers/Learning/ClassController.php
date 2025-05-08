<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Classes;
use Illuminate\Validation\ValidationException;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Classes::select('id', 'name', 'description', 'created_at')
                ->whereNull('deleted_by_id');
                
            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Class list fetched successfully', $result);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch class list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'sometimes|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date'
            ]);
    
            $class = Classes::create($validated);
    
            return ResponseHelper::jsonResponse(201, 'Class created successfully', $class);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create class', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $class = Classes::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$class) {
                return ResponseHelper::jsonResponse(404, 'Class not found');
            }

            return ResponseHelper::jsonResponse(200, 'Class fetched successfully', $class);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch class', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $class = Classes::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$class) {
                return ResponseHelper::jsonResponse(404, 'Class not found');
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date'
            ]);

            $class->update($validated);

            return ResponseHelper::jsonResponse(200, 'Class updated successfully', $class);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update class', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $class = Classes::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$class) {
                return ResponseHelper::jsonResponse(404, 'Class not found');
            }

            $class->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Class deleted successfully');
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete class', $e->getMessage());
        }
    }
}
