<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Baiviet;
use App\Models\Danhmuc;
use App\Models\Quangcao;
use App\Models\Binhluan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $baivietMoi = Baiviet::where('trangthai', true)
            ->with('danhmuc')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $baivietNoiBat = Baiviet::where('trangthai', true)
            ->with('danhmuc')
            ->orderBy('luotxem', 'desc')
            ->take(3)
            ->get();

        $quangcao = Quangcao::where('trangthai', true)->get();
        $danhmucs = Danhmuc::where('trangthai', true)->get();

        return view('frontend.home', compact('baivietMoi', 'baivietNoiBat', 'quangcao', 'danhmucs'));
    }

    public function danhmuc($slug)
    {
        $danhmucs = Danhmuc::where('trangthai', true)->get();
        $danhmuc = Danhmuc::where('slug', $slug)->firstOrFail();
        
        $baiviet = Baiviet::where('danhmuc_id', $danhmuc->id)
            ->where('trangthai', true)
            ->with('danhmuc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('frontend.danhmuc', compact('danhmuc', 'baiviet', 'danhmucs'));
    }

    public function baiviet($slug)
    {
        $danhmucs = Danhmuc::where('trangthai', true)->get();
        $baiviet = Baiviet::where('slug', $slug)->firstOrFail();
        $baiviet->increment('luotxem');

        $baivietLienquan = Baiviet::where('danhmuc_id', $baiviet->danhmuc_id)
            ->where('id', '!=', $baiviet->id)
            ->where('trangthai', true)
            ->with('danhmuc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('frontend.baiviet', compact('baiviet', 'baivietLienquan', 'danhmucs'));
    }

    public function search(Request $request)
    {
        $query = Baiviet::where('trangthai', true)
            ->with('danhmuc', 'user');

        // Tìm kiếm cơ bản
        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function($q) use ($searchTerm) {
                $q->where('tieude', 'like', "%{$searchTerm}%")
                  ->orWhere('tomtat', 'like', "%{$searchTerm}%")
                  ->orWhere('noidung', 'like', "%{$searchTerm}%");
            });
        }

        // Tìm kiếm nâng cao
        if ($request->filled('advanced')) {
            // Lọc theo danh mục
            if ($request->filled('danhmuc_id')) {
                $query->where('danhmuc_id', $request->danhmuc_id);
            }

            // Lọc theo khoảng thời gian
            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // Sắp xếp
            switch ($request->get('sort', 'newest')) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'most_viewed':
                    $query->orderBy('luotxem', 'desc');
                    break;
                case 'relevance':
                    if ($request->filled('q')) {
                        $searchTerm = $request->q;
                        $query->orderByRaw("
                            CASE 
                                WHEN tieude LIKE ? THEN 3
                                WHEN tomtat LIKE ? THEN 2
                                WHEN noidung LIKE ? THEN 1
                                ELSE 0
                            END DESC
                        ", ["%{$searchTerm}%", "%{$searchTerm}%", "%{$searchTerm}%"]);
                    }
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            // Mặc định sắp xếp theo thời gian cho tìm kiếm cơ bản
            $query->orderBy('created_at', 'desc');
        }

        $baiviet = $query->paginate(12)->withQueryString();
        $danhmucs = Danhmuc::where('trangthai', true)->get();

        $searchResults = $baiviet->total();
        $searchTerm = $request->q;

        return view('frontend.search', compact('baiviet', 'danhmucs', 'searchResults', 'searchTerm'));
    }

    public function postComment(Request $request, $id)
    {
        $request->validate([
            'noidung' => 'required|min:5|max:1000'
        ]);

        $baiviet = Baiviet::findOrFail($id);

        Binhluan::create([
            'noidung' => $request->noidung,
            'baiviet_id' => $id,
            'user_id' => Auth::id(),
            'duyet' => false // Chờ duyệt
        ]);

        return redirect()->back()->with('success', 'Bình luận của bạn đã được gửi và đang chờ duyệt!');
    }
}