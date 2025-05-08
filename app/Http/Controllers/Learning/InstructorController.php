<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Instructor;
use Illuminate\Validation\ValidationException;

class InstructorController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Instructor::select('id', 'name', 'phone', 'status', 'created_at')
                ->whereNull('deleted_by_id');
                
            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Instructor list fetched successfully', $result);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch instructor list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'name' => 'required|string|max:255',
                'phone' => 'sometimes|string|max:20',
                'bio' => 'sometimes|string'
            ]);

            $instructor = Instructor::create($validated);

            return ResponseHelper::jsonResponse(201, 'Instructor created successfully', $instructor);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create instructor', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $instructor = Instructor::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$instructor) {
                return ResponseHelper::jsonResponse(404, 'Instructor not found');
            }

            return ResponseHelper::jsonResponse(200, 'Instructor fetched successfully', $instructor);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch instructor', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $instructor = Instructor::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$instructor) {
                return ResponseHelper::jsonResponse(404, 'Instructor not found');
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'phone' => 'sometimes|string|max:20',
                'bio' => 'sometimes|string',
                'status' => 'sometimes|integer'
            ]);

            $instructor->update($validated);

            return ResponseHelper::jsonResponse(200, 'Instructor updated successfully', $instructor);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update instructor', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $instructor = Instructor::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$instructor) {
                return ResponseHelper::jsonResponse(404, 'Instructor not found');
            }

            $instructor->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Instructor deleted successfully');
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete instructor', $e->getMessage());
        }
    }
}
