<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ChuyểnĐộng247</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Palette hiện đại, chuyên nghiệp hơn */
            --primary-color: #0f4c81; /* Classic Blue */
            --primary-dark: #092e50;
            --secondary-color: #c0392b; /* Deep Red */
            --accent-color: #f39c12;
            --bg-body: #f7f8fa; /* Rất nhạt, tạo cảm giác trắng sạch */
            --bg-white: #ffffff;
            --text-main: #2c3e50; /* Darker text for readability */
            --text-secondary: #6c757d;
            --text-muted: #888888;
            
            /* Spacing & Borders */
            --border-radius-sm: 6px;
            --border-radius-md: 10px;
            --box-shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --box-shadow-hover: 0 8px 15px rgba(0,0,0,0.1);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Typography Override */
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Merriweather', serif;
            font-weight: 700;
            color: var(--text-main);
        }
        
        a {
            text-decoration: none;
            color: var(--text-main);
            transition: color 0.2s ease;
        }

        a:hover {
            color: var(--primary-color);
        }

        /* --- Navbar Styles --- */
        .navbar {
            background: var(--bg-white) !important;
            box-shadow: 0 1px 10px rgba(0,0,0,0.08);
            padding: 15px 0;
            border-bottom: 3px solid var(--primary-color);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }
        
        /* 💡 Tối ưu: Giảm padding và font size menu để tiết kiệm chiều ngang */
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 600;
            font-size: 0.9rem; /* Giảm nhẹ font */
            padding: 6px 10px !important; /* Giảm padding ngang/dọc */
            border-radius: var(--border-radius-sm);
        }

        .nav-link:hover, .nav-item.active .nav-link {
            color: var(--primary-color) !important;
            background-color: rgba(15, 76, 129, 0.05);
        }

        /* Logo styling */
        .logo {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            overflow: hidden;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* --- Card & Content Styles --- */
        .card {
            border: 1px solid #eee;
            background: var(--bg-white);
            border-radius: var(--border-radius-md);
            box-shadow: var(--box-shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .article-card {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .article-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--box-shadow-hover);
        }

        .article-card img {
            transition: transform 0.5s ease;
        }

        .article-card:hover img {
            transform: scale(1.03);
        }
        
        /* Làm dịu các màu nền card header */
        .card-header.bg-primary {
            background-color: var(--primary-color) !important;
        }
        .card-header.bg-success {
            background-color: #27ae60 !important;
        }
        .card-header.bg-info {
            background-color: #3498db !important;
        }

        /* Badge Styling - Sử dụng nền nhạt và chữ đậm */
        .badge {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            padding: 0.4em 0.8em;
            border-radius: 4px;
        }

        .badge.bg-primary {
            background-color: rgba(15, 76, 129, 0.1) !important;
            color: var(--primary-color) !important;
        }
        
        .badge.bg-danger {
            background-color: rgba(192, 57, 43, 0.1) !important;
            color: var(--secondary-color) !important;
        }
        .badge.bg-success {
            background-color: rgba(39, 174, 96, 0.1) !important;
            color: #27ae60 !important;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 8px 20px;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Section Titles */
        .section-title {
            position: relative;
            padding-left: 15px;
            margin-bottom: 25px;
            border-left: 4px solid var(--secondary-color);
            font-size: 1.6rem;
            font-weight: 700;
        }
        
        .section-title::after { display: none; }

        /* 💡 Tối ưu: Thu hẹp ô tìm kiếm và làm gọn nút */
        .search-form input {
            max-width: 120px; /* Giới hạn chiều rộng input */
            border-radius: 20px 0 0 20px;
            border: 1px solid #e0e0e0;
            padding-left: 15px;
        }
        .search-form .btn {
            border-radius: 0 20px 20px 0;
            border: 1px solid #e0e0e0;
            border-left: none;
            color: var(--text-secondary);
            padding: 0.25rem 0.5rem; /* Giảm padding nút tìm kiếm */
        }
        .search-form #advancedSearchToggle {
            padding: 0.25rem 0.5rem;
        }
        
        /* Advanced Search Panel */
        .advanced-search-panel {
            position: absolute;
            top: 120%;
            right: 0;
            width: 400px;
            z-index: 1000;
            display: none;
            border-radius: var(--border-radius-md);
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        }

        /* Footer */
        footer {
            background-color: #111 !important;
            color: #ecf0f1 !important;
            border-top: 4px solid var(--secondary-color);
        }
        footer .text-muted {
            color: #aeb6bf !important;
        }

        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 45px;
            height: 45px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
        }

        .back-to-top.show { opacity: 1; visibility: visible; }
        .back-to-top:hover { transform: translateY(-3px); background: var(--primary-dark); }
        
        /* Đã xóa CSS cho Mega Menu (như .mega-dropdown-menu) */
        
        /* Custom Dropdown Menu for better style */
        .dropdown-menu {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #eee;
        }
    </style>
    @yield('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="d-flex align-items-center gap-2">
                    <div class="logo text-white">
                        <img src="{{ asset('storage/logo.png') }}" alt="Logo" onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=\'fas fa-bolt\'></i>';">
                    </div>
                    <div class="d-flex flex-column">
                        <span class="fw-bold lh-1" style="font-family: 'Merriweather', serif; color: var(--primary-color)">ChuyểnĐộng<span class="text-danger">247</span></span>
                        <small class="text-muted fw-normal" style="font-size: 11px; font-family: 'Inter', sans-serif; letter-spacing: 0.5px;">TIN TỨC MỌI LÚC MỌI NƠI</small>
                    </div>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav"> 
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">TRANG CHỦ</a>
                    </li>
                    
                    @php
                        $danhmucs = App\Models\Danhmuc::where('trangthai', true)->get();
                    @endphp
                    
                    @foreach($danhmucs->take(4) as $dm)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('danhmuc', $dm->slug) }}">{{ strtoupper($dm->tendanhmuc) }}</a>
                    </li>
                    @endforeach

                    @if($danhmucs->count() > 4)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bars me-1"></i> TẤT CẢ
                        </a>
                        <div class="dropdown-menu">
                            @foreach($danhmucs as $danhmuc)
                            <a href="{{ route('danhmuc', $danhmuc->slug) }}" class="dropdown-item">
                                <i class="fas fa-angle-right text-muted me-2"></i>{{ $danhmuc->tendanhmuc }}
                            </a>
                            @endforeach
                        </div>
                    </li>
                    @endif
                    </ul>
                
                <div class="navbar-nav ms-auto position-relative align-items-center gap-2">
                    <form method="GET" action="{{ route('search') }}" class="d-flex search-form position-relative" id="searchForm">
                        <input type="text" name="q" class="form-control form-control-sm" 
                               placeholder="Tìm kiếm..." value="{{ request('q') }}">
                        <button type="submit" class="btn btn-light btn-sm bg-white border-start-0">
                            <i class="fas fa-search text-muted"></i>
                        </button>
                        <button type="button" class="btn btn-sm ms-1 text-muted" id="advancedSearchToggle" title="Nâng cao">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </form>

                    <div class="card advanced-search-panel" id="advancedSearchPanel">
                        <div class="card-body p-4">
                            <h6 class="card-title mb-3 fw-bold border-bottom pb-2">
                                <i class="fas fa-search-plus me-2 text-primary"></i>Tìm kiếm nâng cao
                            </h6>
                            <form method="GET" action="{{ route('search') }}" id="advancedSearchForm">
                                <input type="hidden" name="advanced" value="1">
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Từ khóa</label>
                                    <input type="text" name="q" class="form-control" value="{{ request('q') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted">Danh mục</label>
                                    <select name="danhmuc_id" class="form-select">
                                        <option value="">Tất cả danh mục</option>
                                        @foreach($danhmucs as $danhmuc)
                                        <option value="{{ $danhmuc->id }}">{{ $danhmuc->tendanhmuc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">Tìm kiếm</button>
                                    <button type="button" class="btn btn-light btn-sm" id="closeAdvancedSearch">Đóng</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @auth
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-dark" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 32px; height: 32px;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><span class="dropdown-item-text text-muted small">Xin chào, {{ auth()->user()->name }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                {{-- THÊM LINK HỒ SƠ --}}
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                                        <i class="fas fa-user me-2"></i>Hồ sơ cá nhân
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.change-password') }}">
                                        <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                    </a>
                                </li>
                                {{-- KẾT THÚC PHẦN THÊM --}}
                                @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog me-2"></i>Quản trị</a></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                            Đăng nhập
                        </a>
                        <a href="{{ route('register') }}" class="nav-link">
                            <i class="fas fa-user-plus me-1"></i>Đăng ký
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        @yield('content')
    </main>

    <footer class="pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="text-white mb-3" style="font-family: 'Merriweather', serif;">ChuyểnĐộng<span class="text-danger">247</span></h5>
                    <p class="text-muted small">Trang thông tin điện tử tổng hợp, cập nhật tin tức nóng hổi, đa chiều về mọi mặt đời sống xã hội. Cam kết mang lại giá trị thực cho người đọc.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white mb-3 text-uppercase small fw-bold">Danh mục</h6>
                    <ul class="list-unstyled text-muted small">
                        @foreach($danhmucs->take(5) as $dm)
                        <li class="mb-2"><a href="{{ route('danhmuc', $dm->slug) }}" class="text-decoration-none text-muted hover-white">{{ $dm->tendanhmuc }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-md-4">
                     <h6 class="text-white mb-3 text-uppercase small fw-bold">Liên hệ</h6>
                     <p class="text-muted small"><i class="fas fa-map-marker-alt me-2"></i>Trường đại học An Giang</p>
                     <p class="text-muted small"><i class="fas fa-envelope me-2"></i> contact@cd247.vn</p>
                </div>
            </div>
            <hr class="border-secondary opacity-25 mt-4">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} ChuyểnĐộng247. Designed with <i class="fas fa-heart text-danger"></i>
            </div>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" title="Lên đầu trang">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const advancedSearchToggle = document.getElementById('advancedSearchToggle');
            const advancedSearchPanel = document.getElementById('advancedSearchPanel');
            const closeAdvancedSearch = document.getElementById('closeAdvancedSearch');
            const backToTop = document.getElementById('backToTop');

            if(advancedSearchToggle){
                advancedSearchToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    advancedSearchPanel.style.display = advancedSearchPanel.style.display === 'block' ? 'none' : 'block';
                });
            }
            if(closeAdvancedSearch){
                closeAdvancedSearch.addEventListener('click', function() {
                    advancedSearchPanel.style.display = 'none';
                });
            }
            document.addEventListener('click', function(e) {
                if (advancedSearchToggle && advancedSearchPanel && !advancedSearchToggle.contains(e.target) && !advancedSearchPanel.contains(e.target)) {
                    advancedSearchPanel.style.display = 'none';
                }
            });

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTop.classList.add('show');
                } else {
                    backToTop.classList.remove('show');
                }
            });

            backToTop.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>