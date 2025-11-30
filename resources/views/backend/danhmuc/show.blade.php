@extends('backend.layouts.app')

@section('title', $danhmuc->tendanhmuc)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Chi tiết Danh mục</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('danhmuc.edit', $danhmuc->id) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit"></i> Sửa
        </a>
        <a href="{{ route('danhmuc.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $danhmuc->tendanhmuc }}</h3>
                
                @if($danhmuc->mota)
                <div class="mb-3">
                    <strong>Mô tả:</strong>
                    <p class="text-muted">{{ $danhmuc->mota }}</p>
                </div>
                @endif

                <div class="mb-3">
                    <strong>Slug:</strong>
                    <code>{{ $danhmuc->slug }}</code>
                </div>
            </div>
        </div>

        <!-- Danh sách bài viết trong danh mục -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Bài viết trong danh mục ({{ $danhmuc->baiviet->count() }})</h5>
            </div>
            <div class="card-body">
                @if($danhmuc->baiviet->count() > 0)
                <div class="list-group">
                    @foreach($danhmuc->baiviet->take(10) as $baiviet)
                    <a href="{{ route('baiviet.show', $baiviet->id) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $baiviet->tieude }}</h6>
                            <small>{{ $baiviet->created_at->format('d/m/Y') }}</small>
                        </div>
                        <p class="mb-1 small text-muted">{{ Str::limit($baiviet->tomtat, 100) }}</p>
                        <small>
                            @if($baiviet->trangthai)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-danger">Ẩn</span>
                            @endif
                            • {{ $baiviet->luotxem }} lượt xem
                        </small>
                    </a>
                    @endforeach
                </div>
                @if($danhmuc->baiviet->count() > 10)
                <div class="text-center mt-3">
                    <a href="{{ route('baiviet.index', ['danhmuc_id' => $danhmuc->id]) }}" class="btn btn-sm btn-outline-primary">
                        Xem tất cả {{ $danhmuc->baiviet->count() }} bài viết
                    </a>
                </div>
                @endif
                @else
                <p class="text-muted text-center">Chưa có bài viết nào trong danh mục này.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin danh mục</h5>
            </div>
            <div class="card-body">
                <p><strong>Tổng số bài viết:</strong> 
                    <span class="badge bg-primary">{{ $danhmuc->baiviet->count() }}</span>
                </p>
                
                <p><strong>Trạng thái:</strong> 
                    @if($danhmuc->trangthai)
                        <span class="badge bg-success">Hiển thị</span>
                    @else
                        <span class="badge bg-danger">Ẩn</span>
                    @endif
                </p>
                
                <p><strong>Ngày tạo:</strong> {{ $danhmuc->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật cuối:</strong> {{ $danhmuc->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Thống kê</h5>
            </div>
            <div class="card-body">
                <p><strong>Bài viết hiển thị:</strong> 
                    {{ $danhmuc->baiviet->where('trangthai', true)->count() }}
                </p>
                <p><strong>Bài viết ẩn:</strong> 
                    {{ $danhmuc->baiviet->where('trangthai', false)->count() }}
                </p>
                <p><strong>Tổng lượt xem:</strong> 
                    {{ $danhmuc->baiviet->sum('luotxem') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection