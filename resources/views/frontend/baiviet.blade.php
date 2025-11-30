@extends('frontend.layouts.app')

@section('title', $baiviet->tieude)

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('danhmuc', $baiviet->danhmuc->slug) }}">{{ $baiviet->danhmuc->tendanhmuc }}</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($baiviet->tieude, 50) }}</li>
                </ol>
            </nav>

            <article class="card mb-4">
                @if($baiviet->hinhanh)
                <img src="{{ asset('storage/' . $baiviet->hinhanh) }}" class="card-img-top" alt="{{ $baiviet->tieude }}" style="max-height: 400px; object-fit: cover;">
                @endif
                
                <div class="card-body">
                    <h1 class="card-title h2">{{ $baiviet->tieude }}</h1>
                    
                    <div class="d-flex flex-wrap gap-3 text-muted mb-3">
                        <div>
                            <i class="fas fa-user"></i>
                            {{ $baiviet->user->name }}
                        </div>
                        <div>
                            <i class="fas fa-calendar"></i>
                            {{ $baiviet->created_at->format('d/m/Y') }}
                        </div>
                        <div>
                            <i class="fas fa-eye"></i>
                            {{ $baiviet->luotxem }} lượt xem
                        </div>
                        <div>
                            <i class="fas fa-comments"></i>
                            {{ $baiviet->binhluan->where('duyet', true)->count() }} bình luận
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Tóm tắt:</strong> {{ $baiviet->tomtat }}
                    </div>

                    <div class="article-content">
                        {!! nl2br(e($baiviet->noidung)) !!}
                    </div>

                    <div class="mt-4">
                        <strong>Tags:</strong>
                        <span class="badge bg-secondary">{{ $baiviet->danhmuc->tendanhmuc }}</span>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <strong>Chia sẻ:</strong>
                        <div class="btn-group ms-2" role="group">
                            @php
                                $currentUrl = url()->current();
                                $title = urlencode($baiviet->tieude);
                                $summary = urlencode($baiviet->tomtat);
                            @endphp
                            
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" 
                            target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $title }}" 
                            target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $currentUrl }}" 
                            target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-linkedin"></i> LinkedIn
                            </a>
                            <a href="mailto:?subject={{ $title }}&body={{ $currentUrl }}" 
                            class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-envelope"></i> Email
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            @if($baivietLienquan->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Bài viết liên quan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($baivietLienquan as $baiVietLQ)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                @if($baiVietLQ->hinhanh)
                                <img src="{{ asset('storage/' . $baiVietLQ->hinhanh) }}" alt="{{ $baiVietLQ->tieude }}" 
                                     class="rounded me-3" style="width: 80px; height: 60px; object-fit: cover;">
                                @else
                                <img src="https://via.placeholder.com/80x60" alt="No image" 
                                     class="rounded me-3" style="width: 80px; height: 60px; object-fit: cover;">
                                @endif
                                <div>
                                    <h6 class="mb-1">
                                        <a href="{{ route('baiviet', $baiVietLQ->slug) }}" class="text-decoration-none">
                                            {{ Str::limit($baiVietLQ->tieude, 50) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">{{ $baiVietLQ->created_at->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Bình luận ({{ $baiviet->binhluan->where('duyet', true)->count() }})</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @auth
                    <form method="POST" action="{{ route('binhluan.post', $baiviet->id) }}" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label for="noidung_binhluan" class="form-label">Thêm bình luận</label>
                            <textarea class="form-control @error('noidung') is-invalid @enderror" 
                                    id="noidung_binhluan" name="noidung" rows="3" 
                                    placeholder="Viết bình luận của bạn..." required>{{ old('noidung') }}</textarea>
                            @error('noidung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Gửi bình luận</button>
                        <small class="text-muted ms-2">Bình luận của bạn sẽ được kiểm duyệt trước khi hiển thị</small>
                    </form>
                    @else
                    <div class="alert alert-info">
                        <a href="{{ route('login') }}" class="alert-link">Đăng nhập</a> để bình luận.
                    </div>
                    @endauth

                    <div class="comments-section">
                        @foreach($baiviet->binhluan->where('duyet', true)->sortByDesc('created_at') as $binhluan)
                        <div class="comment-item border-bottom pb-3 mb-3">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($binhluan->user->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="mb-1">{{ $binhluan->user->name }}</h6>
                                        <small class="text-muted">{{ $binhluan->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $binhluan->noidung }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        @if($baiviet->binhluan->where('duyet', true)->count() === 0)
                        <p class="text-muted text-center">Chưa có bình luận nào.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Danh mục</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($danhmucs as $danhmuc)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('danhmuc', $danhmuc->slug) }}" class="text-decoration-none">
                                {{ $danhmuc->tendanhmuc }}
                            </a>
                            <span class="badge bg-primary rounded-pill">{{ $danhmuc->baiviet->where('trangthai', true)->count() }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Bài viết nổi bật</h5>
                </div>
                <div class="card-body">
                    @php
                        $baivietNoibat = App\Models\Baiviet::where('trangthai', true)
                            ->orderBy('luotxem', 'desc')
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @foreach($baivietNoibat as $baiVietNB)
                    <div class="d-flex mb-3">
                        @if($baiVietNB->hinhanh)
                        <img src="{{ asset('storage/' . $baiVietNB->hinhanh) }}" alt="{{ $baiVietNB->tieude }}" 
                             class="rounded me-3" style="width: 60px; height: 45px; object-fit: cover;">
                        @else
                        <img src="https://via.placeholder.com/60x45" alt="No image" 
                             class="rounded me-3" style="width: 60px; height: 45px; object-fit: cover;">
                        @endif
                        <div>
                            <h6 class="mb-1">
                                <a href="{{ route('baiviet', $baiVietNB->slug) }}" class="text-decoration-none">
                                    {{ Str::limit($baiVietNB->tieude, 40) }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                <i class="fas fa-eye"></i> {{ $baiVietNB->luotxem }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @php
                $quangcaoSidebar = App\Models\Quangcao::where('vitri', 'sidebar')
                    ->where('trangthai', true)
                    ->get();
            @endphp
            
            @foreach($quangcaoSidebar as $qc)
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($qc->hinhanh)
                    <img src="{{ asset('storage/' . $qc->hinhanh) }}" alt="{{ $qc->tieude }}" class="img-fluid mb-2 rounded">
                    @endif
                    <h6>{{ $qc->tieude }}</h6>
                    <p class="small text-muted">{{ $qc->noidung }}</p>
                    @if($qc->lienket)
                    <a href="{{ $qc->lienket }}" target="_blank" class="btn btn-sm btn-outline-primary">Xem thêm</a>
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
    /* Article Reading Experience */
    article.card {
        box-shadow: none;
        background: transparent;
        overflow: visible;
    }
    
    article .card-body {
        padding: 0;
    }

    /* Tiêu đề bài viết */
    .card-title.h2 {
        font-size: 2.2rem;
        line-height: 1.3;
        margin-bottom: 1.5rem;
        color: #111;
    }

    /* Meta data */
    .text-muted i {
        color: var(--primary-color);
        opacity: 0.7;
    }

    /* Sapo (Tóm tắt) */
    .alert-info {
        background-color: #f0f7ff;
        border: none;
        border-left: 4px solid var(--primary-color);
        border-radius: 4px;
        font-size: 1.1rem;
        font-weight: 500;
        color: #2c3e50;
        padding: 20px;
        margin-bottom: 30px;
        font-family: 'Merriweather', serif;
    }

    /* Nội dung bài viết */
    .article-content {
        font-family: 'Inter', sans-serif;
        font-size: 1.15rem;
        line-height: 1.8;
        color: #222;
    }
    
    .article-content p {
        margin-bottom: 1.5rem;
    }
    
    .article-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 20px 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    /* Bình luận */
    .bg-primary.rounded-circle {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(118, 75, 162, 0.3);
    }
    
    .comment-item {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        border: 1px solid #f0f0f0 !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }
</style>
@endsection 