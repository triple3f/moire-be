<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Info;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;

class InfoController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Info::select(
                'info.id',
                'info.title',
                'info.description',
                'info.category',
                'info.image',
                'info.status',
                'users.name as author_name',
                'info.created_at'
            )
                ->leftJoin('users', 'info.created_by_id', '=', 'users.id')
                ->when($request->search, function($query) use ($request) {
                    $query->where('info.title', 'like', '%'.$request->search.'%')
                        ->orWhere('info.description', 'like', '%'.$request->search.'%');
                })
                ->when($request->category, function($query) use ($request) {
                    $query->where('info.category', $request->category);
                })
                ->when($request->status !== null, function($query) use ($request) {
                    $query->where('info.status', $request->status);
                });
    
            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Info fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch info', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:255',
                'image' => 'required|string',
                'status' => 'integer|in:0,1'
            ]);

            $service = Info::create($validated);

            return ResponseHelper::jsonResponse(201, 'Service created successfully', $service);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create service', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Info::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Service fetched successfully', $service);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Service not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Info::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'string|max:255',
                'subtitle' => 'string|max:255',
                'image' => 'string',
                'status' => 'integer|in:0,1'
            ]);

            $service->update($validated);

            return ResponseHelper::jsonResponse(200, 'Service updated successfully', $service);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update service', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Info::findOrFail($id);
            $service->delete();

            return ResponseHelper::jsonResponse(200, 'Service deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete service', $e->getMessage());
        }
    }
}
