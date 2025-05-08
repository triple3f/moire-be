<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use App\Helpers\ResponseHelper;
use App\Models\Classroom\Topic;
use Illuminate\Validation\ValidationException;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Topic::select(
                    'master_topic.id',
                    'master_topic.title',
                    'master_topic.description',
                    'master_topic.status',
                    'master_topic.created_at',
                    'master_class.name as class_name',
                    'master_instructor.name as instructor_name'
                )
                ->leftJoin('master_class', 'master_topic.class_id', '=', 'master_class.id')
                ->leftJoin('master_instructor', 'master_topic.instructor_id', '=', 'master_instructor.id');
            
            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Topics fetched successfully', $result);
            
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch topics', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $validated = $request->validate([
                'class_id' => 'required|exists:master_class,id',
                'instructor_id' => 'required|exists:master_instructor,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|integer'
            ]);

            $topic = Topic::create($validated);
            return ResponseHelper::jsonResponse(201, 'Topic created successfully', $topic);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create topic', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $topic = Topic::with(['class:id,name', 'instructor:id,name'])
                ->whereNull('deleted_by_id')
                ->find($id);

            if (!$topic) {
                return ResponseHelper::jsonResponse(404, 'Topic not found');
            }

            $formattedTopic = [
                'id' => $topic->id,
                'title' => $topic->title,
                'description' => $topic->description,
                'status' => $topic->status,
                'class_id' => $topic->class->id ?? null,
                'class_name' => $topic->class->name ?? null,
                'instructor_id' => $topic->instructor->id ?? null,
                'instructor_name' => $topic->instructor->name ?? null
            ];

            return ResponseHelper::jsonResponse(200, 'Topic fetched successfully', $formattedTopic);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch topic', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $topic = Topic::whereNull('deleted_by_id')->find($id);

            if (!$topic) {
                return ResponseHelper::jsonResponse(404, 'Topic not found');
            }

            $validated = $request->validate([
                'class_id' => 'required|exists:master_class,id',
                'instructor_id' => 'required|exists:master_instructor,id',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|integer'
            ]);

            $topic->update($validated);
            return ResponseHelper::jsonResponse(200, 'Topic updated successfully', $topic);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update topic', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $topic = Topic::whereNull('deleted_by_id')->find($id);

            if (!$topic) {
                return ResponseHelper::jsonResponse(404, 'Topic not found');
            }

            $topic->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Topic deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete topic', $e->getMessage());
        }
    }
}
