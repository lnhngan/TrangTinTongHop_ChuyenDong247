@extends('backend.layouts.app')

@section('title', 'Quản lý Danh mục')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Quản lý Danh mục</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('danhmuc.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Thêm danh mục
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('danhmuc.index') }}">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm danh mục..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                    <a href="{{ route('danhmuc.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Slug</th>
                <th>Số bài viết</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($danhmucs as $danhmuc)
            <tr>
                <td>{{ $danhmuc->id }}</td>
                <td>{{ $danhmuc->tendanhmuc }}</td>
                <td>{{ $danhmuc->slug }}</td>
                <td>{{ $danhmuc->baiviet->count() }}</td>
                <td>
                    @if($danhmuc->trangthai)
                        <span class="badge bg-success">Hiển thị</span>
                    @else
                        <span class="badge bg-danger">Ẩn</span>
                    @endif
                </td>
                <td>{{ $danhmuc->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('danhmuc.edit', $danhmuc->id) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('danhmuc.destroy', $danhmuc->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Không có danh mục nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Phân trang -->
<div class="d-flex justify-content-center">
    {{ $danhmucs->links() }}
</div>
@endsection