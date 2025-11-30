@extends('frontend.layouts.app')

@section('title', $danhmuc->tendanhmuc)

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item active">{{ $danhmuc->tendanhmuc }}</li>
                </ol>
            </nav>

            <div class="card mb-4">
                <div class="card-body text-center bg-light py-5">
                    <h1 class="display-6">{{ $danhmuc->tendanhmuc }}</h1>
                    @if($danhmuc->mota)
                    <p class="lead text-secondary">{{ $danhmuc->mota }}</p>
                    @endif
                    <p class="text-muted">
                        <i class="fas fa-newspaper"></i> 
                        {{ $baiviet->total() }} bài viết trong danh mục
                    </p>
                </div>
            </div>

            <div class="row">
                @forelse($baiviet as $baiViet)
                <div class="col-md-6 mb-4">
                    <div class="card article-card h-100">
                        @if($baiViet->hinhanh)
                        <img src="{{ asset('storage/' . $baiViet->hinhanh) }}" class="card-img-top" alt="{{ $baiViet->tieude }}" 
                             style="height: 200px; object-fit: cover;">
                        @else
                        <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="{{ $baiViet->tieude }}" 
                             style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($baiViet->tieude, 70) }}</h5>
                            <p class="card-text text-secondary">{{ Str::limit($baiViet->tomtat, 100) }}</p> <div class="d-flex justify-content-between align-items-center text-muted small">
                                <div>
                                    <i class="fas fa-calendar"></i> {{ $baiViet->created_at->format('d/m/Y') }}
                                </div>
                                <div>
                                    <i class="fas fa-eye"></i> {{ $baiViet->luotxem }}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('baiviet', $baiViet->slug) }}" class="btn btn-primary btn-sm">Đọc tiếp</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card text-center py-5">
                        <div class="card-body">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5>Chưa có bài viết nào trong danh mục này</h5>
                            <p class="text-muted">Hãy quay lại sau để xem các bài viết mới.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">Về trang chủ</a>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>

            @if($baiviet->hasPages())
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Page navigation">
                    {{ $baiviet->links() }}
                </nav>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Thống kê</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ $baiviet->total() }}</h4>
                                <small class="text-muted">Bài viết</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">
                                @php
                                    $totalViews = App\Models\Baiviet::where('danhmuc_id', $danhmuc->id)
                                        ->where('trangthai', true)
                                        ->sum('luotxem');
                                @endphp
                                {{ number_format($totalViews) }}
                            </h4>
                            <small class="text-muted">Lượt xem</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Danh mục khác</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($danhmucs->where('id', '!=', $danhmuc->id) as $otherDanhmuc)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('danhmuc', $otherDanhmuc->slug) }}" class="text-decoration-none">
                                {{ $otherDanhmuc->tendanhmuc }}
                            </a>
                            <span class="badge bg-primary rounded-pill">
                                {{ $otherDanhmuc->baiviet->where('trangthai', true)->count() }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Bài viết mới nhất</h5>
                </div>
                <div class="card-body">
                    @php
                        $baivietMoinhat = App\Models\Baiviet::where('trangthai', true)
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @foreach($baivietMoinhat as $baiVietMoi)
                    <div class="d-flex mb-3">
                        @if($baiVietMoi->hinhanh)
                        <img src="{{ asset('storage/' . $baiVietMoi->hinhanh) }}" alt="{{ $baiVietMoi->tieude }}" 
                             class="rounded me-3" style="width: 60px; height: 45px; object-fit: cover;">
                        @else
                        <img src="https://via.placeholder.com/60x45" alt="No image" 
                             class="rounded me-3" style="width: 60px; height: 45px; object-fit: cover;">
                        @endif
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('baiviet', $baiVietMoi->slug) }}" class="text-decoration-none">
                                    {{ Str::limit($baiVietMoi->tieude, 40) }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                {{ $baiVietMoi->created_at->format('d/m') }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.article-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.article-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.breadcrumb {
    background-color: transparent;
    padding: 0;
}

.card-header {
    border-bottom: none;
}
</style>
@endsection