@extends('frontend.layouts.app')

@section('title', 'Trang chủ - ChuyểnĐộng247')

@section('content')
<div class="container mt-4">
    <div class="trending-tag">
        <h3><i class="fas fa-bolt me-2"></i>Tin tức nổi bật trong ngày</h3>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title">
                <i class="fas fa-star me-2"></i>Bài viết nổi bật
            </h2>
            <div class="row">
                @foreach($baivietNoiBat as $index => $baiViet)
                <div class="col-md-4 mb-4">
                    <div class="card article-card h-100 position-relative">
                        @if($index === 0)
                        <div class="featured-badge">
                            <i class="fas fa-crown me-1"></i>Nổi bật
                        </div>
                        @endif
                        @if($baiViet->hinhanh)
                        <img src="{{ asset('storage/' . $baiViet->hinhanh) }}" class="card-img-top" alt="{{ $baiViet->tieude }}" 
                             style="height: 220px; object-fit: cover;">
                        @else
                        <img src="https://via.placeholder.com/300x200/2c5aa0/ffffff?text=ChuyểnĐộng247" class="card-img-top" alt="{{ $baiViet->tieude }}" 
                             style="height: 220px; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $baiViet->danhmuc->tendanhmuc }}</span>
                            </div>
                            <h5 class="card-title flex-grow-1">{{ Str::limit($baiViet->tieude, 70) }}</h5>
                            <p class="card-text text-secondary small">{{ Str::limit($baiViet->tomtat, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <small class="text-muted">
                                    <i class="fas fa-eye me-1"></i>{{ $baiViet->luotxem }}
                                </small>
                                <a href="{{ route('baiviet', $baiViet->slug) }}" class="btn btn-primary btn-sm">
                                    Đọc tiếp <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <h2 class="section-title">
                <i class="fas fa-newspaper me-2"></i>Bài viết mới nhất
            </h2>
            <div class="news-grid">
                @foreach($baivietMoi as $baiViet)
                <div class="card article-card">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            @if($baiViet->hinhanh)
                            <img src="{{ asset('storage/' . $baiViet->hinhanh) }}" class="img-fluid h-100 w-100" alt="{{ $baiViet->tieude }}" 
                                 style="object-fit: cover;">
                            @else
                            <img src="https://via.placeholder.com/200x150/2c5aa0/ffffff?text=CD247" class="img-fluid h-100 w-100" alt="{{ $baiViet->tieude }}" 
                                 style="object-fit: cover;">
                            @endif
                        </div>
                        <div class="col-md-7">
                            <div class="card-body d-flex flex-column h-100">
                                <div class="mb-2">
                                    <span class="badge bg-primary">{{ $baiViet->danhmuc->tendanhmuc }}</span>
                                </div>
                                <h6 class="card-title">{{ Str::limit($baiViet->tieude, 60) }}</h6>
                                <p class="card-text text-secondary small flex-grow-1">{{ Str::limit($baiViet->tomtat, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ $baiViet->created_at->diffForHumans() }}
                                    </small>
                                    <a href="{{ route('baiviet', $baiViet->slug) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-book-reader"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 article-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-folder me-2"></i>Danh mục tin tức
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($danhmucs as $danhmuc)
                        <a href="{{ route('danhmuc', $danhmuc->slug) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-folder-open me-2 text-primary"></i>
                                {{ $danhmuc->tendanhmuc }}
                            </div>
                            <span class="badge bg-primary rounded-pill">
                                {{ $danhmuc->baiviet->where('trangthai', true)->count() }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-4 article-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Thống kê nhanh
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded border">
                                <h4 class="text-primary mb-1 fw-bold">
                                    {{ App\Models\Baiviet::where('trangthai', true)->count() }}
                                </h4>
                                <small class="text-muted">Bài viết</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded border">
                                <h4 class="text-success mb-1 fw-bold">
                                    {{ App\Models\Danhmuc::where('trangthai', true)->count() }}
                                </h4>
                                <small class="text-muted">Danh mục</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded border">
                                <h4 class="text-info mb-1 fw-bold">
                                    {{ number_format(App\Models\Baiviet::sum('luotxem')) }}
                                </h4>
                                <small class="text-muted">Lượt xem</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded border">
                                <h4 class="text-warning mb-1 fw-bold">
                                    {{ App\Models\Binhluan::where('duyet', true)->count() }}
                                </h4>
                                <small class="text-muted">Bình luận</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($quangcao->where('vitri', 'sidebar') as $qc)
            <div class="card mb-4 article-card">
                <div class="card-body text-center">
                    @if($qc->hinhanh)
                    <img src="{{ asset('storage/' . $qc->hinhanh) }}" alt="{{ $qc->tieude }}" class="img-fluid rounded mb-3">
                    @else
                    <div class="bg-primary text-white rounded py-4 mb-3">
                        <i class="fas fa-ad fa-2x"></i>
                    </div>
                    @endif
                    <h6 class="fw-bold">{{ $qc->tieude }}</h6>
                    <p class="small text-secondary">{{ Str::limit($qc->noidung, 80) }}</p> @if($qc->lienket)
                    <a href="{{ $qc->lienket }}" class="btn btn-outline-primary btn-sm">
                        Xem thêm <i class="fas fa-external-link-alt ms-1"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Trending Bar */
    .trending-tag {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: white;
        padding: 15px 20px;
        border-radius: var(--border-radius-sm);
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(15, 76, 129, 0.2);
        display: flex;
        align-items: center;
    }
    .trending-tag h3 {
        font-size: 1.1rem;
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
    }

    /* Badge Override cho trang chủ */
    .featured-badge {
        background: var(--secondary-color);
        box-shadow: 0 4px 10px rgba(192, 57, 43, 0.3);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* News Grid Layout */
    .news-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 24px;
    }
    
    /* Card tinh chỉnh riêng cho trang chủ */
    .card-img-top, .img-fluid {
        border-radius: var(--border-radius-md);
    }
    
    /* Sidebar List */
    .list-group-item {
        border: none;
        border-bottom: 1px solid #f0f0f0;
        padding: 12px 0;
        background: transparent;
    }
    .list-group-item:hover {
        background: transparent;
        padding-left: 5px;
        color: var(--primary-color);
    }
    
    /* Responsive */
    @media (min-width: 768px) {
        .news-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (min-width: 992px) {
        .col-md-8 .news-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection