<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Announcement;
use Illuminate\Validation\ValidationException;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = Announcement::select('id', 'title', 'content', 'status', 'created_at');
            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Announcement list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch announcement list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $validated = $request->validate([
                'title' => 'required|string',
                'content' => 'required|string',
                'class_id' => 'required|exists:master_class,id',
                'attachment' => 'nullable|string',
            ]);

            $announcement = Announcement::create(array_merge($validated, ['status' => $request->status]));

            return ResponseHelper::jsonResponse(201, 'Announcement created successfully', $announcement);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create announcement', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $announcement = Announcement::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$announcement) {
                return ResponseHelper::jsonResponse(404, 'Announcement not found');
            }

            return ResponseHelper::jsonResponse(200, 'Announcement fetched successfully', $announcement);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch announcement', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $announcement = Announcement::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$announcement) {
                return ResponseHelper::jsonResponse(404, 'Announcement not found');
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string',
                'content' => 'sometimes|required|string',
                'topic_id' => 'sometimes|required|exists:master_topic,id',
                'attachment' => 'nullable|string',
                'status' => 'sometimes|required|in:draft,published'
            ]);

            $announcement->update($validated);

            return ResponseHelper::jsonResponse(200, 'Announcement updated successfully', $announcement);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update announcement', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $announcement = Announcement::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$announcement) {
                return ResponseHelper::jsonResponse(404, 'Announcement not found');
            }

            $announcement->update([
                'deleted_by_id' => AuthHelper::getUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Announcement deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete announcement', $e->getMessage());
        }
    }
}