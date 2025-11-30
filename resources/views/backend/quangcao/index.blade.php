@extends('backend.layouts.app')

@section('title', 'Quản lý Quảng cáo')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Quản lý Quảng cáo</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('quangcao.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm quảng cáo
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('quangcao.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Tìm tiêu đề, nội dung..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="vitri" class="form-control">
                        <option value="">Tất cả vị trí</option>
                        @foreach($vi_tri_options as $value => $label)
                        <option value="{{ $value }}" {{ request('vitri') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="trangthai" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="1" {{ request('trangthai') === '1' ? 'selected' : '' }}>Hiển thị</option>
                        <option value="0" {{ request('trangthai') === '0' ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions -->
<form method="POST" action="{{ route('quangcao.bulk-action') }}" id="bulk-form">
    @csrf
    <div class="row mb-3">
        <div class="col-md-4">
            <select name="action" class="form-control" id="bulk-action">
                <option value="">-- Hành động --</option>
                <option value="activate">Kích hoạt</option>
                <option value="deactivate">Ẩn</option>
                <option value="delete">Xóa</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-secondary" onclick="applyBulkAction()">Áp dụng</button>
        </div>
        <div class="col-md-6 text-end">
            <strong>Tổng số: {{ $quangcaos->total() }} quảng cáo</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th width="50">
                        <input type="checkbox" id="select-all">
                    </th>
                    <th>Hình ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Vị trí</th>
                    <th>Liên kết</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th width="120">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quangcaos as $quangcao)
                <tr>
                    <td>
                        <input type="checkbox" name="ids[]" value="{{ $quangcao->id }}" class="row-checkbox">
                    </td>
                    <td>
                        @if($quangcao->hinhanh)
                            <img src="{{ asset('storage/' . $quangcao->hinhanh) }}" alt="{{ $quangcao->tieude }}" 
                                 style="width: 80px; height: 60px; object-fit: cover;" class="rounded">
                        @else
                            <img src="https://via.placeholder.com/80x60?text=No+Image" alt="No image" 
                                 style="width: 80px; height: 60px; object-fit: cover;" class="rounded">
                        @endif
                    </td>
                    <td>
                        <strong>{{ $quangcao->tieude }}</strong>
                        <br>
                        <small class="text-muted">{{ Str::limit($quangcao->noidung, 50) }}</small>
                    </td>
                    <td>
                        <span class="badge bg-info">{{ $vi_tri_options[$quangcao->vitri] ?? $quangcao->vitri }}</span>
                    </td>
                    <td>
                        @if($quangcao->lienket)
                            <a href="{{ $quangcao->lienket }}" target="_blank" class="text-decoration-none">
                                {{ Str::limit($quangcao->lienket, 30) }}
                            </a>
                        @else
                            <span class="text-muted">Không có</span>
                        @endif
                    </td>
                    <td>
                        @if($quangcao->trangthai)
                            <span class="badge bg-success">Hiển thị</span>
                        @else
                            <span class="badge bg-danger">Ẩn</span>
                        @endif
                    </td>
                    <td>{{ $quangcao->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('quangcao.show', $quangcao->id) }}" class="btn btn-sm btn-info" title="Xem">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('quangcao.edit', $quangcao->id) }}" class="btn btn-sm btn-primary" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('quangcao.destroy', $quangcao->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa quảng cáo này?')" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-ad fa-3x text-muted mb-3"></i>
                        <p>Không có quảng cáo nào.</p>
                        <a href="{{ route('quangcao.create') }}" class="btn btn-primary">Thêm quảng cáo đầu tiên</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</form>

<!-- Phân trang -->
@if($quangcaos->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Hiển thị {{ $quangcaos->firstItem() }} - {{ $quangcaos->lastItem() }} của {{ $quangcaos->total() }} quảng cáo
    </div>
    <div>
        {{ $quangcaos->links() }}
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    // Bulk actions
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    function applyBulkAction() {
        const action = document.getElementById('bulk-action').value;
        const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
        
        if (!action) {
            alert('Vui lòng chọn một hành động!');
            return;
        }
        
        if (checkedBoxes.length === 0) {
            alert('Vui lòng chọn ít nhất một quảng cáo!');
            return;
        }
        
        if (action === 'delete' && !confirm('Bạn có chắc chắn muốn xóa các quảng cáo đã chọn?')) {
            return;
        }
        
        document.getElementById('bulk-form').submit();
    }
</script>
@endsection