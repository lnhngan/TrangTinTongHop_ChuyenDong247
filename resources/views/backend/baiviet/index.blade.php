@extends('backend.layouts.app')

@section('title', 'Quản lý Bài viết')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Quản lý Bài viết</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('baiviet.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm bài viết
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Advanced Search Form -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Tìm kiếm nâng cao</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('baiviet.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Từ khóa..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="danhmuc_id" class="form-control">
                        <option value="">Tất cả danh mục</option>
                        @foreach($danhmucs as $danhmuc)
                        <option value="{{ $danhmuc->id }}" {{ request('danhmuc_id') == $danhmuc->id ? 'selected' : '' }}>
                            {{ $danhmuc->tendanhmuc }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="trangthai" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="1" {{ request('trangthai') === '1' ? 'selected' : '' }}>Hiển thị</option>
                        <option value="0" {{ request('trangthai') === '0' ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" placeholder="Từ ngày" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" placeholder="Đến ngày" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Tìm</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions -->
<form method="POST" action="{{ route('baiviet.bulk-action') }}" id="bulk-form">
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
            <strong>Tổng số: {{ $baiviets->total() }} bài viết</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th width="50">
                        <input type="checkbox" id="select-all">
                    </th>
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th>Lượt xem</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th width="120">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($baiviets as $baiviet)
                <tr>
                    <td>
                        <input type="checkbox" name="ids[]" value="{{ $baiviet->id }}" class="row-checkbox">
                    </td>
                    <td>{{ $baiviet->id }}</td>
                    <td>
                        @if($baiviet->hinhanh)
                            <img src="{{ asset('storage/' . $baiviet->hinhanh) }}" alt="{{ $baiviet->tieude }}" 
                                 style="width: 60px; height: 40px; object-fit: cover;" class="rounded">
                        @else
                            <img src="https://via.placeholder.com/60x40?text=No+Image" alt="No image" 
                                 style="width: 60px; height: 40px; object-fit: cover;" class="rounded">
                        @endif
                    </td>
                    <td>
                        <strong>{{ Str::limit($baiviet->tieude, 50) }}</strong>
                        <br>
                        <small class="text-muted">by {{ $baiviet->user->name }}</small>
                    </td>
                    <td>
                        <span class="badge bg-info">{{ $baiviet->danhmuc->tendanhmuc }}</span>
                    </td>
                    <td>
                        <span class="badge bg-secondary">{{ $baiviet->luotxem }}</span>
                    </td>
                    <td>
                        @if($baiviet->trangthai)
                            <span class="badge bg-success">Hiển thị</span>
                        @else
                            <span class="badge bg-danger">Ẩn</span>
                        @endif
                    </td>
                    <td>{{ $baiviet->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('baiviet.show', $baiviet->id) }}" class="btn btn-sm btn-info" title="Xem">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('baiviet.edit', $baiviet->id) }}" class="btn btn-sm btn-primary" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('baiviet.destroy', $baiviet->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?')" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p>Không có bài viết nào.</p>
                        <a href="{{ route('baiviet.create') }}" class="btn btn-primary">Thêm bài viết đầu tiên</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</form>

<!-- Phân trang -->
@if($baiviets->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Hiển thị {{ $baiviets->firstItem() }} - {{ $baiviets->lastItem() }} của {{ $baiviets->total() }} bài viết
    </div>
    <div>
        {{ $baiviets->links() }}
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
            alert('Vui lòng chọn ít nhất một bài viết!');
            return;
        }
        
        if (action === 'delete' && !confirm('Bạn có chắc chắn muốn xóa các bài viết đã chọn?')) {
            return;
        }
        
        document.getElementById('bulk-form').submit();
    }

    // Auto-submit search on enter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    });
</script>
@endsection