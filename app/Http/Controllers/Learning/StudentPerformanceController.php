<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\StudentPerformance;
use Illuminate\Validation\ValidationException;

class StudentPerformanceController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = StudentPerformance::select(
                    'id', 'student_id', 'class_id', 'topic_id',
                    'quiz_score', 'assignment_score', 'attendance',
                    'participation', 'final_score', 'status',
                    'created_at'
                )
                ->whereNull('deleted_by_id');

            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Student performance list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch student performance list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $validated = $request->validate([
                'student_id' => 'required|exists:master_student,id',
                'quiz_id' => 'nullable|exists:master_quiz,id',
                'assignment_id' => 'nullable|exists:master_assignment,id',
                'score' => 'required|numeric|min:0|max:100',
                'status' => 'required|in:submitted,graded,completed',
                'submitted_at' => 'required|date',
                'graded_at' => 'nullable|date|after:submitted_at'
            ]);

            $performance = StudentPerformance::create($validated);

            return ResponseHelper::jsonResponse(201, 'Student performance created successfully', $performance);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create student performance', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $performance = StudentPerformance::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$performance) {
                return ResponseHelper::jsonResponse(404, 'Student performance not found');
            }

            return ResponseHelper::jsonResponse(200, 'Student performance fetched successfully', $performance);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch student performance', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $performance = StudentPerformance::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$performance) {
                return ResponseHelper::jsonResponse(404, 'Student performance not found');
            }

            $validated = $request->validate([
                'student_id' => 'sometimes|required|exists:master_student,id',
                'class_id' => 'sometimes|required|exists:master_class,id',
                'topic_id' => 'sometimes|required|exists:master_topic,id',
                'quiz_score' => 'sometimes|required|numeric|min:0|max:100',
                'assignment_score' => 'sometimes|required|numeric|min:0|max:100',
                'attendance' => 'sometimes|required|numeric|min:0|max:100',
                'participation' => 'sometimes|required|numeric|min:0|max:100',
                'final_score' => 'sometimes|required|numeric|min:0|max:100',
                'status' => 'sometimes|required|in:passed,failed,in_progress'
            ]);

            $performance->update($validated);

            return ResponseHelper::jsonResponse(200, 'Student performance updated successfully', $performance);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update student performance', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $performance = StudentPerformance::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$performance) {
                return ResponseHelper::jsonResponse(404, 'Student performance not found');
            }

            $performance->update([
                'deleted_by_id' => AuthHelper::getUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Student performance deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete student performance', $e->getMessage());
        }
    }
}