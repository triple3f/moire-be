<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Lesson;
use Illuminate\Validation\ValidationException;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Lesson::select('id', 'topic_id', 'title', 'created_at')
                ->whereNull('deleted_by_id');
                
            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Lesson list fetched successfully', $result);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch lesson list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'topic_id' => 'required|exists:master_topic,id',
                'title' => 'required|string|max:255',
                'description' => 'sometimes|string',
                'attachment' => 'sometimes|string',
                'link' => 'sometimes|url',
                'image' => 'sometimes|string'
            ]);

            $lesson = Lesson::create($validated);

            return ResponseHelper::jsonResponse(201, 'Lesson created successfully', $lesson);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create lesson', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $lesson = Lesson::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$lesson) {
                return ResponseHelper::jsonResponse(404, 'Lesson not found');
            }

            return ResponseHelper::jsonResponse(200, 'Lesson fetched successfully', $lesson);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch lesson', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $lesson = Lesson::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$lesson) {
                return ResponseHelper::jsonResponse(404, 'Lesson not found');
            }

            $validated = $request->validate([
                'topic_id' => 'sometimes|required|exists:master_topic,id',
                'title' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|string',
                'attachment' => 'sometimes|string',
                'link' => 'sometimes|url',
                'image' => 'sometimes|string'
            ]);

            $lesson->update($validated);

            return ResponseHelper::jsonResponse(200, 'Lesson updated successfully', $lesson);
            
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update lesson', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $lesson = Lesson::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$lesson) {
                return ResponseHelper::jsonResponse(404, 'Lesson not found');
            }

            $lesson->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Lesson deleted successfully');
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete lesson', $e->getMessage());
        }
    }
}
