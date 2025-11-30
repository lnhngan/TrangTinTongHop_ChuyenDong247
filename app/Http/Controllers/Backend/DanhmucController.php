<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Danhmuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DanhmucController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $danhmucs = Danhmuc::when($search, function($query) use ($search) {
            return $query->where('tendanhmuc', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('backend.danhmuc.index', compact('danhmucs', 'search'));
    }

    public function create()
    {
        return view('backend.danhmuc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tendanhmuc' => 'required|max:255|unique:danhmuc',
            'mota' => 'nullable',
            'trangthai' => 'required|boolean'
        ]);

        Danhmuc::create([
            'tendanhmuc' => $request->tendanhmuc,
            'slug' => Str::slug($request->tendanhmuc),
            'mota' => $request->mota,
            'trangthai' => $request->trangthai
        ]);

        return redirect()->route('danhmuc.index')
            ->with('success', 'Thêm danh mục thành công!');
    }

    public function show($id)
    {
        $danhmuc = Danhmuc::findOrFail($id);
        return view('backend.danhmuc.show', compact('danhmuc'));
    }

    public function edit($id)
    {
        $danhmuc = Danhmuc::findOrFail($id);
        return view('backend.danhmuc.edit', compact('danhmuc'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tendanhmuc' => 'required|max:255|unique:danhmuc,tendanhmuc,' . $id,
            'mota' => 'nullable',
            'trangthai' => 'required|boolean'
        ]);

        $danhmuc = Danhmuc::findOrFail($id);
        $danhmuc->update([
            'tendanhmuc' => $request->tendanhmuc,
            'slug' => Str::slug($request->tendanhmuc),
            'mota' => $request->mota,
            'trangthai' => $request->trangthai
        ]);

        return redirect()->route('danhmuc.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy($id)
    {
        $danhmuc = Danhmuc::findOrFail($id);
        
        // Kiểm tra xem danh mục có bài viết không
        if ($danhmuc->baiviet()->count() > 0) {
            return redirect()->route('danhmuc.index')
                ->with('error', 'Không thể xóa danh mục vì có bài viết đang sử dụng!');
        }

        $danhmuc->delete();

        return redirect()->route('danhmuc.index')
            ->with('success', 'Xóa danh mục thành công!');
    }
}