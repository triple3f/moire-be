<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\AuthHelper;
use App\Helpers\ResponseHelper;
use App\Helpers\FilterHelper;
use App\Models\Classroom\Certificate;
use Illuminate\Validation\ValidationException;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $query = Certificate::with(['student:id,name', 'issuer:id,name']);

            $result = FilterHelper::filterAndPaginate($query, $request);

            return ResponseHelper::jsonResponse(200, 'Certificate list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch certificate list', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            AuthHelper::requireAuth();

            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'nullable|string',
                'file_url' => 'required|string',
                'student_id' => 'required|exists:master_student,id',
                'issued_by' => 'required|exists:master_instructor,id',
                'issued_date' => 'required|date'
            ]);

            $certificate = Certificate::create($validated);

            return ResponseHelper::jsonResponse(201, 'Certificate created successfully', $certificate);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create certificate', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            AuthHelper::requireAuth();

            $certificate = Certificate::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$certificate) {
                return ResponseHelper::jsonResponse(404, 'Certificate not found');
            }

            return ResponseHelper::jsonResponse(200, 'Certificate fetched successfully', $certificate);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch certificate', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            AuthHelper::requireAuth();

            $certificate = Certificate::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$certificate) {
                return ResponseHelper::jsonResponse(404, 'Certificate not found');
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string',
                'description' => 'nullable|string',
                'file_url' => 'sometimes|required|string',
                'student_id' => 'sometimes|required|exists:master_student,id',
                'issued_by' => 'sometimes|required|exists:users,id',
                'issued_date' => 'sometimes|required|date'
            ]);

            $certificate->update($validated);

            return ResponseHelper::jsonResponse(200, 'Certificate updated successfully', $certificate);
        } catch (ValidationException $e) {
            $errors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(422, 'Validation error', $errors);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update certificate', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            AuthHelper::requireAuth();

            $certificate = Certificate::whereNull('deleted_by_id')
                ->where('id', $id)
                ->first();

            if (!$certificate) {
                return ResponseHelper::jsonResponse(404, 'Certificate not found');
            }

            $certificate->update([
                'deleted_by_id' => AuthHelper::getAuthUserId()
            ]);

            return ResponseHelper::jsonResponse(200, 'Certificate deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete certificate', $e->getMessage());
        }
    }
}
