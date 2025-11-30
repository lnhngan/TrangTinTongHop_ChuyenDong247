<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Quangcao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuangcaoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $vitri = $request->get('vitri');
        $trangthai = $request->get('trangthai');
        
        $quangcaos = Quangcao::when($search, function($query) use ($search) {
                return $query->where('tieude', 'like', "%{$search}%")
                           ->orWhere('noidung', 'like', "%{$search}%");
            })
            ->when($vitri, function($query) use ($vitri) {
                return $query->where('vitri', $vitri);
            })
            ->when($trangthai !== null, function($query) use ($trangthai) {
                return $query->where('trangthai', $trangthai);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $vi_tri_options = [
            'header' => 'Header',
            'sidebar' => 'Sidebar', 
            'footer' => 'Footer',
            'popup' => 'Popup'
        ];

        return view('backend.quangcao.index', compact('quangcaos', 'search', 'vitri', 'trangthai', 'vi_tri_options'));
    }

    public function create()
    {
        $vi_tri_options = [
            'header' => 'Header',
            'sidebar' => 'Sidebar',
            'footer' => 'Footer', 
            'popup' => 'Popup'
        ];
        return view('backend.quangcao.create', compact('vi_tri_options'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tieude' => 'required|max:255',
            'noidung' => 'required',
            'lienket' => 'nullable|url',
            'hinhanh' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'vitri' => 'required|in:header,sidebar,footer,popup',
            'trangthai' => 'required|boolean'
        ]);

        $hinhanhPath = $request->file('hinhanh')->store('quangcao', 'public');

        Quangcao::create([
            'tieude' => $request->tieude,
            'noidung' => $request->noidung,
            'lienket' => $request->lienket,
            'hinhanh' => $hinhanhPath,
            'vitri' => $request->vitri,
            'trangthai' => $request->trangthai
        ]);

        return redirect()->route('quangcao.index')
            ->with('success', 'Thêm quảng cáo thành công!');
    }

    public function show($id)
    {
        $quangcao = Quangcao::findOrFail($id);
        return view('backend.quangcao.show', compact('quangcao'));
    }

    public function edit($id)
    {
        $quangcao = Quangcao::findOrFail($id);
        $vi_tri_options = [
            'header' => 'Header',
            'sidebar' => 'Sidebar',
            'footer' => 'Footer',
            'popup' => 'Popup'
        ];
        return view('backend.quangcao.edit', compact('quangcao', 'vi_tri_options'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tieude' => 'required|max:255',
            'noidung' => 'required',
            'lienket' => 'nullable|url',
            'hinhanh' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'vitri' => 'required|in:header,sidebar,footer,popup',
            'trangthai' => 'required|boolean'
        ]);

        $quangcao = Quangcao::findOrFail($id);

        $hinhanhPath = $quangcao->hinhanh;
        if ($request->hasFile('hinhanh')) {
            // Xóa ảnh cũ
            if ($quangcao->hinhanh) {
                Storage::disk('public')->delete($quangcao->hinhanh);
            }
            $hinhanhPath = $request->file('hinhanh')->store('quangcao', 'public');
        }

        $quangcao->update([
            'tieude' => $request->tieude,
            'noidung' => $request->noidung,
            'lienket' => $request->lienket,
            'hinhanh' => $hinhanhPath,
            'vitri' => $request->vitri,
            'trangthai' => $request->trangthai
        ]);

        return redirect()->route('quangcao.index')
            ->with('success', 'Cập nhật quảng cáo thành công!');
    }

    public function destroy($id)
    {
        $quangcao = Quangcao::findOrFail($id);
        
        // Xóa ảnh
        if ($quangcao->hinhanh) {
            Storage::disk('public')->delete($quangcao->hinhanh);
        }

        $quangcao->delete();

        return redirect()->route('quangcao.index')
            ->with('success', 'Xóa quảng cáo thành công!');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->get('action');
        $ids = $request->get('ids');

        if (!$ids) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một quảng cáo!');
        }

        switch ($action) {
            case 'delete':
                foreach ($ids as $id) {
                    $quangcao = Quangcao::find($id);
                    if ($quangcao && $quangcao->hinhanh) {
                        Storage::disk('public')->delete($quangcao->hinhanh);
                    }
                    $quangcao->delete();
                }
                return redirect()->back()->with('success', 'Đã xóa ' . count($ids) . ' quảng cáo!');
            
            case 'activate':
                Quangcao::whereIn('id', $ids)->update(['trangthai' => true]);
                return redirect()->back()->with('success', 'Đã kích hoạt ' . count($ids) . ' quảng cáo!');
            
            case 'deactivate':
                Quangcao::whereIn('id', $ids)->update(['trangthai' => false]);
                return redirect()->back()->with('success', 'Đã ẩn ' . count($ids) . ' quảng cáo!');
        }

        return redirect()->back()->with('error', 'Hành động không hợp lệ!');
    }
}