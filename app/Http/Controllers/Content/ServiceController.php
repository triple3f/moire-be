<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\Service;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Service::select('id', 'title', 'subtitle', 'image', 'status', 'created_at')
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
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'sometimes|integer|in:0,1',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $validated['image'] = $imageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'services/' . $imageName,
                    file_get_contents($image)
                );
            }

            $validated['created_by_id'] = AuthHelper::getAuthUserId();
            $service = Service::create($validated);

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
            
            $service = Service::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Service fetched successfully', $service);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Service not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Service::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'subtitle' => 'sometimes|string|max:255',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'sometimes|integer|in:0,1',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);

            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($service->image) {
                    Storage::disk('public')->delete('services/' . $service->image);
                }
                
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $validated['image'] = $imageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'services/' . $imageName,
                    file_get_contents($image)
                );
            }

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
            
            $service = Service::findOrFail($id);
            
            // Delete image if exists
            if ($service->image) {
                Storage::disk('public')->delete('services/' . $service->image);
            }
            
            $service->delete();

            return ResponseHelper::jsonResponse(200, 'Service deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete service', $e->getMessage());
        }
    }
}
