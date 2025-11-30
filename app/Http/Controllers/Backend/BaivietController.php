<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Baiviet;
use App\Models\Danhmuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BaivietController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $danhmuc_id = $request->get('danhmuc_id');
        $trangthai = $request->get('trangthai');
        $date_from = $request->get('date_from');
        $date_to = $request->get('date_to');
        
        $baiviets = Baiviet::with('danhmuc', 'user')
            ->when($search, function($query) use ($search) {
                return $query->where('tieude', 'like', "%{$search}%")
                           ->orWhere('tomtat', 'like', "%{$search}%")
                           ->orWhere('noidung', 'like', "%{$search}%");
            })
            ->when($danhmuc_id, function($query) use ($danhmuc_id) {
                return $query->where('danhmuc_id', $danhmuc_id);
            })
            ->when($trangthai !== null, function($query) use ($trangthai) {
                return $query->where('trangthai', $trangthai);
            })
            ->when($date_from, function($query) use ($date_from) {
                return $query->whereDate('created_at', '>=', $date_from);
            })
            ->when($date_to, function($query) use ($date_to) {
                return $query->whereDate('created_at', '<=', $date_to);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $danhmucs = Danhmuc::where('trangthai', true)->get();

        return view('backend.baiviet.index', compact('baiviets', 'search', 'danhmucs', 'danhmuc_id', 'trangthai', 'date_from', 'date_to'));
    }

    public function create()
    {
        $danhmucs = Danhmuc::where('trangthai', true)->get();
        return view('backend.baiviet.create', compact('danhmucs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tieude' => 'required|max:255|unique:baiviet',
            'tomtat' => 'required',
            'noidung' => 'required',
            'danhmuc_id' => 'required|exists:danhmuc,id',
            'hinhanh' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'trangthai' => 'required|boolean'
        ]);

        $hinhanhPath = null;
        if ($request->hasFile('hinhanh')) {
            $hinhanhPath = $request->file('hinhanh')->store('baiviet', 'public');
        }

        Baiviet::create([
            'tieude' => $request->tieude,
            'slug' => Str::slug($request->tieude),
            'tomtat' => $request->tomtat,
            'noidung' => $request->noidung,
            'hinhanh' => $hinhanhPath,
            'trangthai' => $request->trangthai,
            'danhmuc_id' => $request->danhmuc_id,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('baiviet.index')
            ->with('success', 'Thêm bài viết thành công!');
    }

    public function show($id)
    {
        $baiviet = Baiviet::with('danhmuc', 'user', 'binhluan')->findOrFail($id);
        return view('backend.baiviet.show', compact('baiviet'));
    }

    public function edit($id)
    {
        $baiviet = Baiviet::findOrFail($id);
        $danhmucs = Danhmuc::where('trangthai', true)->get();
        return view('backend.baiviet.edit', compact('baiviet', 'danhmucs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tieude' => 'required|max:255|unique:baiviet,tieude,' . $id,
            'tomtat' => 'required',
            'noidung' => 'required',
            'danhmuc_id' => 'required|exists:danhmuc,id',
            'hinhanh' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'trangthai' => 'required|boolean'
        ]);

        $baiviet = Baiviet::findOrFail($id);

        $hinhanhPath = $baiviet->hinhanh;
        if ($request->hasFile('hinhanh')) {
            // Xóa ảnh cũ nếu có
            if ($baiviet->hinhanh) {
                Storage::disk('public')->delete($baiviet->hinhanh);
            }
            $hinhanhPath = $request->file('hinhanh')->store('baiviet', 'public');
        }

        $baiviet->update([
            'tieude' => $request->tieude,
            'slug' => Str::slug($request->tieude),
            'tomtat' => $request->tomtat,
            'noidung' => $request->noidung,
            'hinhanh' => $hinhanhPath,
            'trangthai' => $request->trangthai,
            'danhmuc_id' => $request->danhmuc_id
        ]);

        return redirect()->route('baiviet.index')
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy($id)
    {
        $baiviet = Baiviet::findOrFail($id);
        
        // Xóa ảnh nếu có
        if ($baiviet->hinhanh) {
            Storage::disk('public')->delete($baiviet->hinhanh);
        }

        $baiviet->delete();

        return redirect()->route('baiviet.index')
            ->with('success', 'Xóa bài viết thành công!');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->get('action');
        $ids = $request->get('ids');

        if (!$ids) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một bài viết!');
        }

        switch ($action) {
            case 'delete':
                foreach ($ids as $id) {
                    $baiviet = Baiviet::find($id);
                    if ($baiviet && $baiviet->hinhanh) {
                        Storage::disk('public')->delete($baiviet->hinhanh);
                    }
                    $baiviet->delete();
                }
                return redirect()->back()->with('success', 'Đã xóa ' . count($ids) . ' bài viết!');
            
            case 'activate':
                Baiviet::whereIn('id', $ids)->update(['trangthai' => true]);
                return redirect()->back()->with('success', 'Đã kích hoạt ' . count($ids) . ' bài viết!');
            
            case 'deactivate':
                Baiviet::whereIn('id', $ids)->update(['trangthai' => false]);
                return redirect()->back()->with('success', 'Đã ẩn ' . count($ids) . ' bài viết!');
        }

        return redirect()->back()->with('error', 'Hành động không hợp lệ!');
    }
}