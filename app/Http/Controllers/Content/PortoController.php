<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\Porto;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortoController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Porto::select('id', 'title', 'subtitle', 'image', 'link', 'status', 'created_at')
                ->when($request->search, function($query) use ($request) {
                    $query->where('title', 'like', '%'.$request->search.'%')
                        ->orWhere('subtitle', 'like', '%'.$request->search.'%');
                })
                ->when($request->status !== null, function($query) use ($request) {
                    $query->where('status', $request->status);
                });

            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Portfolios fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch portfolios', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:255',
                'link' => 'sometimes|string|max:255',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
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
                    'portfolios/' . $imageName,
                    file_get_contents($image)
                );
            }

            $validated['created_by_id'] = AuthHelper::getAuthUserId();
            $porto = Porto::create($validated);

            return ResponseHelper::jsonResponse(201, 'Portfolio created successfully', $porto);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create portfolio', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $porto = Porto::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Portfolio fetched successfully', $porto);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Portfolio not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $porto = Porto::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'subtitle' => 'sometimes|string|max:255',
                'link' => 'sometimes|string|max:255',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'status' => 'sometimes|integer|in:0,1',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);

            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($porto->image) {
                    Storage::disk('public')->delete('portfolios/' . $porto->image);
                }
                
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $validated['image'] = $imageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'portfolios/' . $imageName,
                    file_get_contents($image)
                );
            }

            $porto->update($validated);

            return ResponseHelper::jsonResponse(200, 'Portfolio updated successfully', $porto);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update portfolio', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $porto = Porto::findOrFail($id);
            
            // Delete image if exists
            if ($porto->image) {
                Storage::disk('public')->delete('portfolios/' . $porto->image);
            }
            
            $porto->delete();

            return ResponseHelper::jsonResponse(200, 'Portfolio deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete portfolio', $e->getMessage());
        }
    }
}
