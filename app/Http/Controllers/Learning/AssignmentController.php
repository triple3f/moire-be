<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Assignment;
use Illuminate\Validation\ValidationException;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = Assignment::select(
                    'id', 'title', 'description', 'topic_id', 
                    'due_date', 'max_score', 'attachment', 
                    'status', 'created_at'
                )
                ->whereNull('deleted_by_id');

            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Assignment list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch assignment list', $e->getMessage());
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
                'due_date' => 'required|date',
                'max_score' => 'required|integer',
                'attachment' => 'nullable|string',
                'status' => 'required|in:draft,published,closed'
            ]);

            $assignment = Assignment::create($validated);

            return ResponseHelper::jsonResponse(201, 'Assignment created successfully', $assignment);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create assignment', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $assignment = Assignment::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$assignment) {
                return ResponseHelper::jsonResponse(404, 'Assignment not found');
            }

            return ResponseHelper::jsonResponse(200, 'Assignment fetched successfully', $assignment);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch assignment', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $assignment = Assignment::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$assignment) {
                return ResponseHelper::jsonResponse(404, 'Assignment not found');
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string',
                'description' => 'nullable|string',
                'topic_id' => 'sometimes|required|exists:master_topic,id',
                'due_date' => 'sometimes|required|date',
                'max_score' => 'sometimes|required|integer',
                'attachment' => 'nullable|string',
                'status' => 'sometimes|required|in:draft,published,closed'
            ]);

            $assignment->update($validated);

            return ResponseHelper::jsonResponse(200, 'Assignment updated successfully', $assignment);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update assignment', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $assignment = Assignment::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$assignment) {
                return ResponseHelper::jsonResponse(404, 'Assignment not found');
            }

            $assignment->update([
                'deleted_by_id' => AuthHelper::getUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Assignment deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete assignment', $e->getMessage());
        }
    }
}