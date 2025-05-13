<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Offer;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Offer::select('id', 'title', 'subtitle', 'image', 'status', 'created_at')
                ->when($request->search, function($query) use ($request) {
                    $query->where('title', 'like', '%'.$request->search.'%')
                        ->orWhere('subtitle', 'like', '%'.$request->search.'%');
                })
                ->when($request->status !== null, function($query) use ($request) {
                    $query->where('status', $request->status);
                });

            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Services fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch services', $e->getMessage());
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

            $service = Offer::create($validated);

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
            
            $service = Offer::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Service fetched successfully', $service);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Service not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Offer::findOrFail($id);
            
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
            
            $service = Offer::findOrFail($id);
            $service->delete();

            return ResponseHelper::jsonResponse(200, 'Service deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete service', $e->getMessage());
        }
    }
}
