@extends('backend.layouts.app')

@section('title', 'Quản lý Bình luận')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Quản lý Bình luận</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('binhluan.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm bình luận
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('binhluan.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Tìm nội dung, người dùng..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="baiviet_id" class="form-control">
                        <option value="">Tất cả bài viết</option>
                        @foreach($baiviets as $baiviet)
                        <option value="{{ $baiviet->id }}" {{ request('baiviet_id') == $baiviet->id ? 'selected' : '' }}>
                            {{ Str::limit($baiviet->tieude, 40) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="duyet" class="form-control">
                        <option value="">Tất cả trạng thái</option>
                        <option value="1" {{ request('duyet') === '1' ? 'selected' : '' }}>Đã duyệt</option>
                        <option value="0" {{ request('duyet') === '0' ? 'selected' : '' }}>Chờ duyệt</option>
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
<form method="POST" action="{{ route('binhluan.bulk-action') }}" id="bulk-form">
    @csrf
    <div class="row mb-3">
        <div class="col-md-4">
            <select name="action" class="form-control" id="bulk-action">
                <option value="">-- Hành động --</option>
                <option value="approve">Duyệt</option>
                <option value="reject">Từ chối</option>
                <option value="delete">Xóa</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-secondary" onclick="applyBulkAction()">Áp dụng</button>
        </div>
        <div class="col-md-6 text-end">
            <strong>Tổng số: {{ $binhluans->total() }} bình luận</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th width="50">
                        <input type="checkbox" id="select-all">
                    </th>
                    <th>Nội dung</th>
                    <th>Bài viết</th>
                    <th>Người bình luận</th>
                    <th>Trạng thái</th>
                    <th>Ngày đăng</th>
                    <th width="120">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($binhluans as $binhluan)
                <tr>
                    <td>
                        <input type="checkbox" name="ids[]" value="{{ $binhluan->id }}" class="row-checkbox">
                    </td>
                    <td>
                        <div class="comment-content">
                            {{ Str::limit($binhluan->noidung, 100) }}
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('baiviet.show', $binhluan->baiviet_id) }}" target="_blank" class="text-decoration-none">
                            {{ Str::limit($binhluan->baiviet->tieude, 40) }}
                        </a>
                    </td>
                    <td>
                        <strong>{{ $binhluan->user->name }}</strong>
                        <br>
                        <small class="text-muted">{{ $binhluan->user->email }}</small>
                    </td>
                    <td>
                        @if($binhluan->duyet)
                            <span class="badge bg-success">Đã duyệt</span>
                        @else
                            <span class="badge bg-warning">Chờ duyệt</span>
                        @endif
                    </td>
                    <td>{{ $binhluan->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if(!$binhluan->duyet)
                        <form action="{{ route('binhluan.approve', $binhluan->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" title="Duyệt">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('binhluan.edit', $binhluan->id) }}" class="btn btn-sm btn-primary" title="Sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('binhluan.destroy', $binhluan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa bình luận này?')" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <p>Không có bình luận nào.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</form>

<!-- Phân trang -->
@if($binhluans->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Hiển thị {{ $binhluans->firstItem() }} - {{ $binhluans->lastItem() }} của {{ $binhluans->total() }} bình luận
    </div>
    <div>
        {{ $binhluans->links() }}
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
            alert('Vui lòng chọn ít nhất một bình luận!');
            return;
        }
        
        if (action === 'delete' && !confirm('Bạn có chắc chắn muốn xóa các bình luận đã chọn?')) {
            return;
        }
        
        document.getElementById('bulk-form').submit();
    }
</script>
@endsection