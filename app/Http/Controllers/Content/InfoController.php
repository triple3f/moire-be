<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Info;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InfoController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Info::select(
                'content_info.id',
                'content_info.title',
                'content_info.content',
                'content_info.category',
                'content_info.image',
                'content_info.status',
                'users.name as author_name',
                'content_info.created_at'
            )
                ->leftJoin('users', 'content_info.created_by_id', '=', 'users.id')
                ->when($request->search, function($query) use ($request) {
                    $query->where('content_info.title', 'like', '%'.$request->search.'%')
                        ->orWhere('content_info.description', 'like', '%'.$request->search.'%');
                })
                ->when($request->category, function($query) use ($request) {
                    $query->where('content_info.category', $request->category);
                })
                ->when($request->status !== null, function($query) use ($request) {
                    $query->where('content_info.status', $request->status);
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
                'content' => 'required|string',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'category' => 'required|string',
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
                    'info/' . $imageName,
                    file_get_contents($image)
                );
            }

            $validated['created_by_id'] = AuthHelper::getAuthUserId();
            $info = Info::create($validated);

            return ResponseHelper::jsonResponse(201, 'Info created successfully', $info);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create info', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $info = Info::select(
                'content_info.id',
                'content_info.title',
                'content_info.content',
                'content_info.category',
                'content_info.image',
                'content_info.status',
                'users.name as author_name',
                'content_info.created_at'
            )
            ->leftJoin('users', 'content_info.created_by_id', '=', 'users.id')
            ->where('content_info.id', $id)
            ->firstOrFail();
            
            return ResponseHelper::jsonResponse(200, 'Info fetched successfully', $info);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Info not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $info = Info::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'category' => 'sometimes|string',
                'status' => 'sometimes|integer|in:0,1',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);

            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($info->image) {
                    Storage::disk('public')->delete('info/' . $info->image);
                }
                
                $image = $request->file('image');
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $validated['image'] = $imageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'info/' . $imageName,
                    file_get_contents($image)
                );
            }

            $info->update($validated);

            return ResponseHelper::jsonResponse(200, 'Info updated successfully', $info);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update info', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $info = Info::findOrFail($id);
            
            // Delete image if exists
            if ($info->image) {
                Storage::disk('public')->delete('info/' . $info->image);
            }
            
            $info->delete();

            return ResponseHelper::jsonResponse(200, 'Info deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete info', $e->getMessage());
        }
    }
}
