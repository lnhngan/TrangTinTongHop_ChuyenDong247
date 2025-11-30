@extends('backend.layouts.app')

@section('title', $baiviet->tieude)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Chi tiết Bài viết</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('baiviet.edit', $baiviet->id) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit"></i> Sửa
        </a>
        <a href="{{ route('baiviet.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $baiviet->tieude }}</h3>
                
                @if($baiviet->hinhanh)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $baiviet->hinhanh) }}" alt="{{ $baiviet->tieude }}" 
                         class="img-fluid rounded" style="max-height: 400px; width: auto;">
                </div>
                @endif

                <div class="mb-3">
                    <strong>Tóm tắt:</strong>
                    <p class="text-muted">{{ $baiviet->tomtat }}</p>
                </div>

                <div class="mb-3">
                    <strong>Nội dung:</strong>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($baiviet->noidung)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin bài viết</h5>
            </div>
            <div class="card-body">
                <p><strong>Danh mục:</strong> {{ $baiviet->danhmuc->tendanhmuc }}</p>
                <p><strong>Người đăng:</strong> {{ $baiviet->user->name }}</p>
                <p><strong>Lượt xem:</strong> {{ $baiviet->luotxem }}</p>
                <p><strong>Trạng thái:</strong> 
                    @if($baiviet->trangthai)
                        <span class="badge bg-success">Hiển thị</span>
                    @else
                        <span class="badge bg-danger">Ẩn</span>
                    @endif
                </p>
                <p><strong>Ngày tạo:</strong> {{ $baiviet->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật cuối:</strong> {{ $baiviet->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection