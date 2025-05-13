<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Content\Testimoni;
use Illuminate\Validation\ValidationException;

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
                'user_image as image',
                'company_name as company',
                'company_image as company_image',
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
                'name' => 'required|string|max:255',
                'comment' => 'required|string',
                'rating' => 'required|integer|min:1|max:5'
            ]);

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
                'name' => 'string|max:255',
                'comment' => 'string',
                'rating' => 'integer|min:1|max:5'
            ]);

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
            $testimoni->delete();

            return ResponseHelper::jsonResponse(200, 'Testimoni deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete testimoni', $e->getMessage());
        }
    }
}
