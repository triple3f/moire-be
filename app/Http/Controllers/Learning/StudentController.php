<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Instructor;
use App\Models\Classroom\Student;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = Student::select('id', 'name', 'bio', 'phone', 'status', 'created_at')
                ->whereNull('deleted_by_id');

            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Student list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch student list', $e->getMessage());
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

            $student = Student::create($validated);

            return ResponseHelper::jsonResponse(201, 'Student created successfully', $student);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create student', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $student = Student::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$student) {
                return ResponseHelper::jsonResponse(404, 'Student not found');
            }

            return ResponseHelper::jsonResponse(200, 'Student fetched successfully', $student);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch student', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $student = Student::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$student) {
                return ResponseHelper::jsonResponse(404, 'Student not found');
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'phone' => 'sometimes|string|max:20',
                'bio' => 'sometimes|string',
                'status' => 'sometimes|integer'
            ]);

            $student->update($validated);

            return ResponseHelper::jsonResponse(200, 'Student updated successfully', $student);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update student', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $student = Student::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$student) {
                return ResponseHelper::jsonResponse(404, 'Student not found');
            }

            $student->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Student deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete student', $e->getMessage());
        }
    }
}
