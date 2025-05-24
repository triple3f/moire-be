<?php

namespace App\Http\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\FilterHelper;
use App\Models\Entry;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Models\Region\MasterCity;
use App\Models\Region\MasterDistrict;
use App\Models\Region\MasterProvince;

class EntryController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'province_code' => 'required|exists:master_province,code',
                'city_code' => 'required|exists:master_city,code',
                // 'district_code' => 'required|exists:master_district,code',
                'address' => 'required|string',
                'toren_size' => 'nullable|string',
                'duration' => 'nullable|string'
            ]);
    
            // Ambil ID dari masing-masing master data berdasarkan code
            $province = MasterProvince::where('code', $validated['province_code'])->first();
            $city = MasterCity::where('code', $validated['city_code'])->first();
            // $district = MasterDistrict::where('code', $validated['district_code'])->first();
    
            // Ganti code dengan id untuk disimpan
            $entryData = array_merge($validated, [
                'province_id' => $province->id,
                'city_id' => $city->id,
                'district_id' => null,
                'status' => Entry::STATUS_UNPROCESS
            ]);
    
            // Hapus field code yang tidak digunakan
            unset($entryData['province_code']);
            unset($entryData['city_code']);
            unset($entryData['district_code']);
    
            $entry = Entry::create($entryData);
    
            return ResponseHelper::jsonResponse(201, 'Entry created successfully', $entry);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create entry', $e->getMessage());
        }
    }
    
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'province_code' => 'required|exists:master_province,code',
                'city_code' => 'required|exists:master_city,code',
                'district_code' => 'required|exists:master_district,code',
                'address' => 'required|string',
                'toren_size' => 'nullable|string',
                'duration' => 'nullable|string'
            ]);

            $validated['status'] = Entry::STATUS_UNPROCESS;
            $entry = Entry::create($validated);

            return ResponseHelper::jsonResponse(201, 'Entry created successfully', $entry);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to create entry', $e->getMessage());
        }
    }

    public function index(Request $request)
    {
        try {
            AuthHelper::requireAuth();
            $query = Entry::with([
                'province:id,name as province_name', 
                'city:id,name as city_name', 
                'district:id,name as district_name'
            ])
            ->select(
                'id', 
                'customer_name', 
                'phone', 
                'province_id', 
                'city_id', 
                'district_id', 
                'address', 
                'status', 
                'created_at'
            )
            ->when($request->search, function($query) use ($request) {
                $query->where('customer_name', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            })
            ->when($request->status !== null, function($query) use ($request) {
                $query->where('status', $request->status);
            });

            $statusMap = Entry::statusMap();
            $result = FilterHelper::filterAndPaginate($query, $request, $statusMap);
    
            return ResponseHelper::jsonResponse(200, 'Entries fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch entries', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $entry = Entry::with(['province', 'city', 'district'])->findOrFail($id);
            return ResponseHelper::jsonResponse(200, 'Entry fetched successfully', $entry);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(404, 'Entry not found', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $entry = Entry::findOrFail($id);
            
            $validated = $request->validate([
                'customer_name' => 'string|max:255',
                'phone' => 'string|max:20',
                'province_code' => 'exists:master_province,code',
                'city_code' => 'exists:master_city,code',
                'district_code' => 'exists:master_district,code',
                'address' => 'string',
                'status' => 'integer|in:0,1,2,3',
                'toren_size' => 'nullable|string',
                'duration' => 'nullable|string'
            ]);

            $entry->update($validated);

            return ResponseHelper::jsonResponse(200, 'Entry updated successfully', $entry);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to update entry', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $entry = Entry::findOrFail($id);
            $entry->delete();

            return ResponseHelper::jsonResponse(200, 'Entry deleted successfully');
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to delete entry', $e->getMessage());
        }
    }
}