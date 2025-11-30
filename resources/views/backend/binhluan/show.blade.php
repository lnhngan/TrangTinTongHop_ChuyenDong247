@extends('backend.layouts.app')

@section('title', 'Chi tiết Bình luận')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Chi tiết Bình luận</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('binhluan.edit', $binhluan->id) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit"></i> Sửa
        </a>
        <a href="{{ route('binhluan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Nội dung bình luận</h5>
            </div>
            <div class="card-body">
                <div class="border p-3 bg-light rounded">
                    {{ $binhluan->noidung }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin bình luận</h5>
            </div>
            <div class="card-body">
                <p><strong>Người bình luận:</strong> 
                    <br>{{ $binhluan->user->name }}
                    <br><small class="text-muted">{{ $binhluan->user->email }}</small>
                </p>
                
                <p><strong>Bài viết:</strong>
                    <br><a href="{{ route('baiviet.show', $binhluan->baiviet_id) }}" target="_blank" class="text-decoration-none">
                        {{ $binhluan->baiviet->tieude }}
                    </a>
                </p>
                
                <p><strong>Trạng thái:</strong> 
                    @if($binhluan->duyet)
                        <span class="badge bg-success">Đã duyệt</span>
                    @else
                        <span class="badge bg-warning">Chờ duyệt</span>
                    @endif
                </p>
                
                <p><strong>Ngày đăng:</strong> {{ $binhluan->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật cuối:</strong> {{ $binhluan->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @if(!$binhluan->duyet)
        <div class="card mt-3">
            <div class="card-body text-center">
                <form action="{{ route('binhluan.approve', $binhluan->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Duyệt bình luận
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection