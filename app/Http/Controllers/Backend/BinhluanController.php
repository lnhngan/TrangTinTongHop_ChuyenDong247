<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Binhluan;
use App\Models\Baiviet;
use Illuminate\Http\Request;

class BinhluanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $baiviet_id = $request->get('baiviet_id');
        $duyet = $request->get('duyet');
        
        $binhluans = Binhluan::with('user', 'baiviet')
            ->when($search, function($query) use ($search) {
                return $query->where('noidung', 'like', "%{$search}%")
                           ->orWhereHas('user', function($q) use ($search) {
                               $q->where('name', 'like', "%{$search}%");
                           });
            })
            ->when($baiviet_id, function($query) use ($baiviet_id) {
                return $query->where('baiviet_id', $baiviet_id);
            })
            ->when($duyet !== null, function($query) use ($duyet) {
                return $query->where('duyet', $duyet);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $baiviets = Baiviet::where('trangthai', true)->get();

        return view('backend.binhluan.index', compact('binhluans', 'search', 'baiviets', 'baiviet_id', 'duyet'));
    }

    public function create()
    {
        $baiviets = Baiviet::where('trangthai', true)->get();
        return view('backend.binhluan.create', compact('baiviets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'noidung' => 'required',
            'baiviet_id' => 'required|exists:baiviet,id',
            'duyet' => 'required|boolean'
        ]);

        Binhluan::create([
            'noidung' => $request->noidung,
            'baiviet_id' => $request->baiviet_id,
            'user_id' => auth()->id(),
            'duyet' => $request->duyet
        ]);

        return redirect()->route('binhluan.index')
            ->with('success', 'Thêm bình luận thành công!');
    }

    public function show($id)
    {
        $binhluan = Binhluan::with('user', 'baiviet')->findOrFail($id);
        return view('backend.binhluan.show', compact('binhluan'));
    }

    public function edit($id)
    {
        $binhluan = Binhluan::findOrFail($id);
        $baiviets = Baiviet::where('trangthai', true)->get();
        return view('backend.binhluan.edit', compact('binhluan', 'baiviets'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'noidung' => 'required',
            'baiviet_id' => 'required|exists:baiviet,id',
            'duyet' => 'required|boolean'
        ]);

        $binhluan = Binhluan::findOrFail($id);
        $binhluan->update($request->all());

        return redirect()->route('binhluan.index')
            ->with('success', 'Cập nhật bình luận thành công!');
    }

    public function destroy($id)
    {
        $binhluan = Binhluan::findOrFail($id);
        $binhluan->delete();

        return redirect()->route('binhluan.index')
            ->with('success', 'Xóa bình luận thành công!');
    }

    public function approve($id)
    {
        $binhluan = Binhluan::findOrFail($id);
        $binhluan->update(['duyet' => true]);

        return redirect()->back()->with('success', 'Đã duyệt bình luận!');

    }

    public function bulkAction(Request $request)
    {
        $action = $request->get('action');
        $ids = $request->get('ids');

        if (!$ids) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một bình luận!');
        }

        switch ($action) {
            case 'delete':
                Binhluan::whereIn('id', $ids)->delete();
                return redirect()->back()->with('success', 'Đã xóa ' . count($ids) . ' bình luận!');
            
            case 'approve':
                Binhluan::whereIn('id', $ids)->update(['duyet' => true]);
                return redirect()->back()->with('success', 'Đã duyệt ' . count($ids) . ' bình luận!');
            
            case 'reject':
                Binhluan::whereIn('id', $ids)->update(['duyet' => false]);
                return redirect()->back()->with('success', 'Đã từ chối ' . count($ids) . ' bình luận!');
        }

        return redirect()->back()->with('error', 'Hành động không hợp lệ!');
    }
}