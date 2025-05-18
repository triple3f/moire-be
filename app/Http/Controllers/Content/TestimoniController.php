<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Content\Testimoni;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class TestimoniController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Testimoni::select(
                'id',
                'user_name as name',
                'user_title as title',
                DB::raw("CONCAT('/storage/testimonials/users/', user_image) as image"),
                'company_name as company',
                DB::raw("CONCAT('/storage/testimonials/companies/', company_image) as company_image"),
                'testimon as comment',
                'rating as rating',
                'status',
                'created_at'
            )
                ->when($request->search, function($query) use ($request) {
                    $query->where('user_name', 'like', '%'.$request->search.'%')
                        ->orWhere('testimon', 'like', '%'.$request->search.'%');
                });

            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'Testimoni list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch testimoni list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'user_name' => 'required|string|max:255',
                'user_title' => 'required|string|max:255',
                'user_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'company_name' => 'nullable|string|max:255',
                'company_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'testimon' => 'required|string',
                'rating' => 'required|integer|min:1|max:5',
                'status' => 'sometimes|integer|in:0,1',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);
    
            // Generate nama file untuk user image
            if ($request->hasFile('user_image')) {
                $userImage = $request->file('user_image');
                $userImageName = Str::uuid() . '.' . $userImage->getClientOriginalExtension();
                $validated['user_image'] = $userImageName;
                
                // Upload file
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'testimonials/users/' . $userImageName,
                    file_get_contents($userImage)
                );
            }
    
            // Generate nama file untuk company image
            if ($request->hasFile('company_image')) {
                $companyImage = $request->file('company_image');
                $companyImageName = Str::uuid() . '.' . $companyImage->getClientOriginalExtension();
                $validated['company_image'] = $companyImageName;
                
                // Upload file
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'testimonials/companies/' . $companyImageName,
                    file_get_contents($companyImage)
                );
            }
    
            // Set created_by_id
            $validated['created_by_id'] = AuthHelper::getAuthUserId();
    
            $testimoni = Testimoni::create($validated);
    
            return ResponseHelper::jsonResponse(201, 'Testimoni created successfully', $testimoni);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create testimoni', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $testimoni = Testimoni::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Testimoni fetched successfully', $testimoni);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Testimoni not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $testimoni = Testimoni::findOrFail($id);
            
            $validated = $request->validate([
                'user_name' => 'sometimes|string|max:255',
                'user_title' => 'sometimes|string|max:255',
                'user_image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
                'company_name' => 'nullable|string|max:255',
                'company_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'testimon' => 'sometimes|string',
                'rating' => 'sometimes|integer|min:1|max:5',
                'storage_driver' => 'sometimes|string|in:local,google'
            ]);
    
            // Handle update gambar user
            if ($request->hasFile('user_image')) {
                // Hapus file lama jika ada
                if ($testimoni->user_image) {
                    Storage::disk('public')->delete('testimonials/users/' . $testimoni->user_image);
                }
                
                $userImage = $request->file('user_image');
                $userImageName = Str::uuid() . '.' . $userImage->getClientOriginalExtension();
                $validated['user_image'] = $userImageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'testimonials/users/' . $userImageName,
                    file_get_contents($userImage)
                );
            }
    
            // Handle update gambar perusahaan
            if ($request->hasFile('company_image')) {
                // Hapus file lama jika ada
                if ($testimoni->company_image) {
                    Storage::disk('public')->delete('testimonials/companies/' . $testimoni->company_image);
                }
                
                $companyImage = $request->file('company_image');
                $companyImageName = Str::uuid() . '.' . $companyImage->getClientOriginalExtension();
                $validated['company_image'] = $companyImageName;
                
                $driver = $request->input('storage_driver', 'local');
                Storage::disk($driver)->put(
                    'testimonials/companies/' . $companyImageName,
                    file_get_contents($companyImage)
                );
            }

            
            $testimoni->update($validated);
    
            return ResponseHelper::jsonResponse(200, 'Testimoni updated successfully', $testimoni);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update testimoni', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $testimoni = Testimoni::findOrFail($id);
            
            // Hapus file image user jika ada
            if ($testimoni->user_image) {
                Storage::disk('public')->delete($testimoni->user_image);
            }
            
            // Hapus file image company jika ada
            if ($testimoni->company_image) {
                Storage::disk('public')->delete($testimoni->company_image);
            }
            
            $testimoni->delete();
    
            return ResponseHelper::jsonResponse(200, 'Testimoni deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete testimoni', $e->getMessage());
        }
    }
}
