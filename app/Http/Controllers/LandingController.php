<?php

namespace App\Http\Controllers;

use App\Helpers\FilterHelper;
use App\Helpers\ResponseHelper;
use App\Models\Content\Faq;
use App\Models\Content\Info;
use App\Models\Content\Offer;
use App\Models\Content\Porto;
use App\Models\Content\Service;
use App\Models\Content\Testimoni;
use App\Models\MasterParams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        try {
            $domain = env('APP_URL');
            $result = MasterParams::select(
                'id',
                'param',
                'value',
                'image',
                'description',
                'status',
                'created_at'
            )
                ->whereNull('deleted_by_id')
                ->where('param', 'like', 'lp-%')
                ->where('status', 1)
                ->get();
            return ResponseHelper::jsonResponse(200, 'Landing page list fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch landing page list', $e->getMessage());
        }
    }

    public function testimoni(Request $request)
    {
        try {
            $domain = env('APP_URL');
            $query = Testimoni::select(
                'id',
                'user_name as name',
                'user_title as title',
                DB::raw("CONCAT('$domain/storage/testimonials/users/', user_image) as image"),
                'company_name as company',
                DB::raw("CONCAT('$domain/storage/testimonials/companies/', company_image) as company_image"),
                'testimon as comment',
                'rating as rating',
                'status',
                'created_at'
            )
                ->where('status', Testimoni::STATUS_ACTIVE)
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

    public function service(Request $request)
    {
        try {
            $domain = env('APP_URL');
            $query = Service::select(
                'id', 
                'title', 
                'subtitle', 
                DB::raw("CONCAT('$domain/storage/services/', image) as image"),
                'status', 
                'created_at'
            )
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

    public function offer(Request $request)
    {
        try {
            $domain = env('APP_URL');
            $query = Offer::select(
                'id', 
                'title', 
                'subtitle', 
                DB::raw("CONCAT('$domain/storage/offers/', image) as image"),
                'status', 
                'created_at'
            )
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

    public function porto(Request $request)
    {
        try {
            $domain = env('APP_URL');
            $query = Porto::select(
                'id', 
                'title', 
                'subtitle', 
                // 'image', 
                DB::raw("CONCAT('$domain/storage/portofolios/', image) as image"),
                'status', 
                'created_at'
            )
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

    public function faq(Request $request)
    {
        try {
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

    public function info(Request $request)
    {
        try {
            $domain = env('APP_URL');
            $query = Info::select(
                'content_info.id',
                'content_info.title',
                'content_info.content as description',
                'content_info.category',
                DB::raw("CONCAT('$domain/storage/info/', content_info.image) as image"),
                'content_info.status',
                'users.name as author',
                'content_info.created_at'
            )
                ->join('users', 'content_info.created_by_id', '=', 'users.id')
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
            
            return ResponseHelper::jsonResponse(200, 'Services fetched successfully', $result);
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to fetch services', $e->getMessage());
        }
    }
}
