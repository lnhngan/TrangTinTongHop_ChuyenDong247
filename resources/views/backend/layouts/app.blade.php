<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }
        .sidebar .nav-link.active {
            background-color: #007bff;
        }
        .user-info {
            color: #fff;
            padding: 15px;
            border-bottom: 1px solid #495057;
        }
        .user-role-badge {
            font-size: 0.7em;
            padding: 2px 6px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
                <div class="position-sticky pt-3">
                    <!-- User Info -->
                    <div class="user-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-circle fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold">{{ auth()->user()->name }}</div>
                                <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-secondary' }} user-role-badge">
                                    {{ auth()->user()->ten_quyen }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <ul class="nav flex-column mt-3">
                        <!-- Dashboard - Hiển thị cho cả admin và user -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>

                        @auth
                            @if(auth()->user()->isAdmin())
                                <!-- Menu chỉ dành cho Admin -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.index') }}">
                                        <i class="fas fa-users"></i> Quản lý Users
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('danhmuc.index') }}">
                                        <i class="fas fa-folder"></i> Danh mục
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('baiviet.index') }}">
                                        <i class="fas fa-file-alt"></i> Bài viết
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('binhluan.index') }}">
                                        <i class="fas fa-comments"></i> Bình luận
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('quangcao.index') }}">
                                        <i class="fas fa-ad"></i> Quảng cáo
                                    </a>
                                </li>
                            @else
                                <!-- Menu dành cho User thường (nếu có) -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('profile') }}">
                                        <i class="fas fa-user"></i> Hồ sơ cá nhân
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">
                                        <i class="fas fa-history"></i> Lịch sử bình luận
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                    
                    <!-- Logout -->
                    <ul class="nav flex-column mt-3">
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link text-start w-100 text-white">
                                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Header với thông tin user và quyền -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <div>
                        <h1 class="h2">@yield('title', 'Dashboard')</h1>
                        @auth
                            <small class="text-muted">
                                Xin chào, <strong>{{ auth()->user()->name }}</strong> 
                                ({{ auth()->user()->ten_quyen }})
                            </small>
                        @endauth
                    </div>
                    
                    <!-- Thông báo quyền hạn -->
                    @auth
                        @if(!auth()->user()->isAdmin())
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Lưu ý:</strong> Bạn đang đăng nhập với quyền User. 
                                Một số tính năng có thể bị hạn chế.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                    @endauth
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Có lỗi xảy ra:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Kiểm tra quyền truy cập cho các trang admin -->
                @auth
                    @if(!auth()->user()->isAdmin() && Request::is('admin/*') && !Request::is('admin/dashboard'))
                        <div class="alert alert-danger">
                            <i class="fas fa-ban"></i> 
                            <strong>Truy cập bị từ chối!</strong> 
                            Bạn không có quyền truy cập trang này. 
                            <a href="{{ route('admin.dashboard') }}" class="alert-link">Quay về Dashboard</a>
                        </div>
                    @else
                        <!-- Main Content -->
                        @yield('content')
                    @endif
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Vui lòng <a href="{{ route('login') }}" class="alert-link">đăng nhập</a> để tiếp tục.
                    </div>
                @endauth
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Highlight active menu item
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            
            navLinks.forEach(link => {
                if (link.href === currentUrl) {
                    link.classList.add('active');
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>