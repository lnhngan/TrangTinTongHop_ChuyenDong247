@extends('frontend.layouts.app')

@section('title', 'Tìm kiếm - ChuyểnĐộng247')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Tìm kiếm</li>
                </ol>
            </nav>

            <div class="card mb-4 article-card">
                <div class="card-body">
                    <h1 class="h4 mb-4">
                        <i class="fas fa-search me-2"></i>Kết quả tìm kiếm
                    </h1>
                    
                    @if(request()->filled('q') || request()->filled('advanced'))
                    <div class="search-info mb-4 p-3 bg-light rounded">
                        <p class="mb-2">
                            <strong>Tìm thấy {{ $searchResults }} kết quả</strong>
                            @if(request()->filled('q'))
                                cho từ khóa "<strong class="text-primary">{{ request('q') }}</strong>"
                            @endif
                        </p>
                        
                        <div class="d-flex flex-wrap gap-2">
                            @if(request()->filled('danhmuc_id'))
                                @php
                                    $selectedDanhmuc = \App\Models\Danhmuc::find(request('danhmuc_id'));
                                @endphp
                                @if($selectedDanhmuc)
                                <span class="badge bg-primary">
                                    <i class="fas fa-folder me-1"></i>{{ $selectedDanhmuc->tendanhmuc }}
                                </span>
                                @endif
                            @endif

                            @if(request()->filled('start_date') || request()->filled('end_date'))
                                <span class="badge bg-info">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : '...' }}
                                    →
                                    {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : '...' }}
                                </span>
                            @endif

                            <a href="{{ route('search') }}" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-times me-1"></i> Xóa bộ lọc
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="card bg-light mb-4 article-card">
                        <div class="card-body">
                            <form method="GET" action="{{ route('search') }}" class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" name="q" class="form-control" 
                                           placeholder="Nhập từ khóa tìm kiếm..." 
                                           value="{{ request('q') }}">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-1"></i> Tìm kiếm
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($baiviet->count() > 0)
                    <div class="search-results">
                        @foreach($baiviet as $baiViet)
                        <div class="card mb-3 article-card">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    @if($baiViet->hinhanh)
                                    <img src="{{ asset('storage/' . $baiViet->hinhanh) }}" 
                                         class="img-fluid rounded-start h-100" 
                                         alt="{{ $baiViet->tieude }}" 
                                         style="object-fit: cover; min-height: 150px;">
                                    @else
                                    <img src="https://via.placeholder.com/200x150/2c5aa0/ffffff?text=CD247" 
                                         class="img-fluid rounded-start h-100" 
                                         alt="{{ $baiViet->tieude }}"
                                         style="object-fit: cover; min-height: 150px;">
                                    @endif
                                </div>
                                <div class="col-md-9">
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge bg-primary">{{ $baiViet->danhmuc->tendanhmuc }}</span>
                                        </div>
                                        <h5 class="card-title">
                                            <a href="{{ route('baiviet', $baiViet->slug) }}" class="text-decoration-none text-dark">
                                                {{ $baiViet->tieude }}
                                            </a>
                                        </h5>
                                        <p class="card-text text-secondary small">
                                            {{ Str::limit($baiViet->tomtat, 150) }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $baiViet->created_at->format('d/m/Y') }}
                                                •
                                                <i class="fas fa-eye me-1"></i>
                                                {{ $baiViet->luotxem }} lượt xem
                                            </small>
                                            <a href="{{ route('baiviet', $baiViet->slug) }}" class="btn btn-sm btn-primary">
                                                Đọc tiếp <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Page navigation">
                            {{ $baiviet->links() }}
                        </nav>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Không tìm thấy kết quả nào</h4>
                        <p class="text-muted mb-4">
                            @if(request()->filled('q'))
                                Không có bài viết nào phù hợp với từ khóa "<strong>{{ request('q') }}</strong>"
                            @else
                                Vui lòng nhập từ khóa tìm kiếm hoặc thử với các bộ lọc khác
                            @endif
                        </p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="fas fa-home me-1"></i> Về trang chủ
                            </a>
                            <button type="button" class="btn btn-outline-primary" onclick="document.querySelector('input[name=\"q\"]').focus()">
                                <i class="fas fa-redo me-1"></i> Thử tìm kiếm khác
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 article-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-search-plus me-2"></i>Tìm kiếm nâng cao
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('search') }}">
                        <input type="hidden" name="advanced" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Từ khóa</label>
                            <input type="text" name="q" class="form-control" value="{{ request('q') }}" 
                                   placeholder="Nhập từ khóa...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Danh mục</label>
                            <select name="danhmuc_id" class="form-select">
                                <option value="">Tất cả danh mục</option>
                                @foreach($danhmucs as $danhmuc)
                                <option value="{{ $danhmuc->id }}" 
                                        {{ request('danhmuc_id') == $danhmuc->id ? 'selected' : '' }}>
                                    {{ $danhmuc->tendanhmuc }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Từ ngày</label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Đến ngày</label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="{{ request('end_date') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sắp xếp theo</label>
                            <select name="sort" class="form-select">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                                <option value="most_viewed" {{ request('sort') == 'most_viewed' ? 'selected' : '' }}>Xem nhiều nhất</option>
                                <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Độ liên quan</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Tìm kiếm
                            </button>
                            <a href="{{ route('search') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Xóa bộ lọc
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4 article-card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tags me-2"></i>Từ khóa phổ biến
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @php
                            $popularKeywords = ['tin tức', 'thời sự', 'giải trí', 'thể thao', 'công nghệ', 'sức khỏe', 'kinh tế', 'chính trị'];
                        @endphp
                        @foreach($popularKeywords as $keyword)
                        <a href="{{ route('search', ['q' => $keyword]) }}" class="btn btn-outline-primary btn-sm">
                            #{{ $keyword }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card article-card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-fire me-2"></i>Bài viết xem nhiều
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $baivietNoibat = App\Models\Baiviet::where('trangthai', true)
                            ->orderBy('luotxem', 'desc')
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @foreach($baivietNoibat as $index => $baiVietNB)
                    <div class="d-flex mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="flex-shrink-0">
                            <span class="badge bg-danger me-2">{{ $index + 1 }}</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">
                                <a href="{{ route('baiviet', $baiVietNB->slug) }}" class="text-decoration-none">
                                    {{ Str::limit($baiVietNB->tieude, 50) }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i> {{ $baiVietNB->luotxem }} lượt xem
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