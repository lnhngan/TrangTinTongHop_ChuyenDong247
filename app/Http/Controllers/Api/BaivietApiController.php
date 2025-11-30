<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Baiviet;
use App\Models\Danhmuc;
use Illuminate\Http\Request;

class BaivietApiController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->get('limit', 10);
        $danhmuc_id = $request->get('danhmuc_id');
        
        $baiviets = Baiviet::with('danhmuc', 'user')
            ->where('trangthai', true)
            ->when($danhmuc_id, function($query) use ($danhmuc_id) {
                return $query->where('danhmuc_id', $danhmuc_id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($limit);

        return response()->json([
            'success' => true,
            'data' => $baiviets
        ]);
    }

    public function show($slug)
    {
        $baiviet = Baiviet::with('danhmuc', 'user')
            ->where('slug', $slug)
            ->where('trangthai', true)
            ->first();

        if (!$baiviet) {
            return response()->json([
                'success' => false,
                'message' => 'Bài viết không tồn tại'
            ], 404);
        }

        // Tăng lượt xem
        $baiviet->increment('luotxem');

        return response()->json([
            'success' => true,
            'data' => $baiviet
        ]);
    }

    public function danhmuc()
    {
        $danhmucs = Danhmuc::withCount(['baiviet' => function($query) {
            $query->where('trangthai', true);
        }])
        ->where('trangthai', true)
        ->get();

        return response()->json([
            'success' => true,
            'data' => $danhmucs
        ]);
    }
}