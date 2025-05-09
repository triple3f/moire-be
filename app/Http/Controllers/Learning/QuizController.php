<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Quiz;
use Illuminate\Validation\ValidationException;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = Quiz::select(
                    'id', 'title', 'description', 'topic_id', 
                    'duration', 'passing_grade', 'max_attempts', 
                    'start_time', 'end_time', 'status', 'created_at'
                )
                ->whereNull('deleted_by_id');

            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Quiz list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch quiz list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'nullable|string',
                'topic_id' => 'required|exists:master_topic,id',
                'duration' => 'nullable|integer',
                'passing_grade' => 'required|integer',
                'max_attempts' => 'required|integer',
                'start_time' => 'nullable|date',
                'end_time' => 'nullable|date|after:start_time',
                'status' => 'required|in:draft,published,closed'
            ]);

            $quiz = Quiz::create($validated);

            return ResponseHelper::jsonResponse(201, 'Quiz created successfully', $quiz);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create quiz', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $quiz = Quiz::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$quiz) {
                return ResponseHelper::jsonResponse(404, 'Quiz not found');
            }

            return ResponseHelper::jsonResponse(200, 'Quiz fetched successfully', $quiz);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch quiz', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $quiz = Quiz::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$quiz) {
                return ResponseHelper::jsonResponse(404, 'Quiz not found');
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string',
                'description' => 'nullable|string',
                'topic_id' => 'sometimes|required|exists:master_topic,id',
                'duration' => 'nullable|integer',
                'passing_grade' => 'sometimes|required|integer',
                'max_attempts' => 'sometimes|required|integer',
                'start_time' => 'nullable|date',
                'end_time' => 'nullable|date|after:start_time',
                'status' => 'sometimes|required|in:draft,published,closed'
            ]);

            $quiz->update($validated);

            return ResponseHelper::jsonResponse(200, 'Quiz updated successfully', $quiz);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update quiz', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $quiz = Quiz::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$quiz) {
                return ResponseHelper::jsonResponse(404, 'Quiz not found');
            }

            $quiz->update([
                'deleted_by_id' => AuthHelper::getUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Quiz deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete quiz', $e->getMessage());
        }
    }
}
