@extends('backend.layouts.app')

@section('title', $quangcao->tieude)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Chi tiết Quảng cáo</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('quangcao.edit', $quangcao->id) }}" class="btn btn-primary me-2">
            <i class="fas fa-edit"></i> Sửa
        </a>
        <a href="{{ route('quangcao.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center">
                @if($quangcao->hinhanh)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $quangcao->hinhanh) }}" alt="{{ $quangcao->tieude }}" 
                         class="img-fluid rounded" style="max-height: 400px; width: auto;">
                </div>
                @endif

                <h3 class="card-title">{{ $quangcao->tieude }}</h3>
                
                <div class="mb-3">
                    <p class="lead">{{ $quangcao->noidung }}</p>
                </div>

                @if($quangcao->lienket)
                <div class="mb-3">
                    <a href="{{ $quangcao->lienket }}" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> Truy cập liên kết
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin quảng cáo</h5>
            </div>
            <div class="card-body">
                <p><strong>Vị trí:</strong> 
                    <span class="badge bg-info">{{ $vi_tri_options[$quangcao->vitri] ?? $quangcao->vitri }}</span>
                </p>
                
                <p><strong>Trạng thái:</strong> 
                    @if($quangcao->trangthai)
                        <span class="badge bg-success">Hiển thị</span>
                    @else
                        <span class="badge bg-danger">Ẩn</span>
                    @endif
                </p>
                
                <p><strong>Liên kết:</strong> 
                    @if($quangcao->lienket)
                        <a href="{{ $quangcao->lienket }}" target="_blank" class="text-decoration-none">
                            {{ $quangcao->lienket }}
                        </a>
                    @else
                        <span class="text-muted">Không có</span>
                    @endif
                </p>
                
                <p><strong>Ngày tạo:</strong> {{ $quangcao->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật cuối:</strong> {{ $quangcao->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Xem trước</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Đây là cách quảng cáo sẽ hiển thị trên website:</p>
                <div class="border p-3 bg-light rounded text-center">
                    @if($quangcao->hinhanh)
                    <img src="{{ asset('storage/' . $quangcao->hinhanh) }}" alt="Preview" 
                         style="max-width: 100%; height: auto;" class="mb-2">
                    @endif
                    <h6 class="mb-1">{{ $quangcao->tieude }}</h6>
                    <p class="small mb-2">{{ $quangcao->noidung }}</p>
                    @if($quangcao->lienket)
                    <a href="#" class="btn btn-sm btn-outline-primary">Xem thêm</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection