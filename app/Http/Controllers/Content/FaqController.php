<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Faq;
use App\Helpers\ResponseHelper;
use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use Illuminate\Validation\ValidationException;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $query = Faq::select('id', 'question', 'answer', 'category', 'lang', 'status', 'created_at')
                ->when($request->search, function($query) use ($request) {
                    $query->where('question', 'like', '%'.$request->search.'%')
                        ->orWhere('answer', 'like', '%'.$request->search.'%');
                })
                ->when($request->category, function($query) use ($request) {
                    $query->where('category', $request->category);
                })
                ->when($request->lang, function($query) use ($request) {
                    $query->where('lang', $request->lang);
                })
                ->when($request->status !== null, function($query) use ($request) {
                    $query->where('status', $request->status);
                });

            $result = FilterHelper::filterAndPaginate($query, $request);
            
            return ResponseHelper::jsonResponse(200, 'FAQ fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch FAQ', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            
            $validated = $request->validate([
                'question' => 'required|string',
                'answer' => 'required|string',
                'category' => 'required|string',
            ]);

            $validated['created_by_id'] = AuthHelper::getAuthUserId();
            $validated['lang'] = 'id';
            $validated['status'] = 1;

            $faq = Faq::create($validated);

            return ResponseHelper::jsonResponse(201, 'FAQ created successfully', $faq);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create FAQ', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Faq::findOrFail($id);
            
            return ResponseHelper::jsonResponse(200, 'Service fetched successfully', $service);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Service not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();
            
            $faq = Faq::findOrFail($id);
            
            $validated = $request->validate([
                'question' => 'string',
                'answer' => 'string',
                'category' => 'string',
            ]);

            $validated['created_by_id'] = AuthHelper::getAuthUserId();
            $validated['lang'] = 'id';
            $validated['status'] = 1;

            $faq->update($validated);

            return ResponseHelper::jsonResponse(200, 'FAQ updated successfully', $faq);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update FAQ', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();
            
            $service = Faq::findOrFail($id);
            $service->delete();

            return ResponseHelper::jsonResponse(200, 'Service deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete service', $e->getMessage());
        }
    }
}
