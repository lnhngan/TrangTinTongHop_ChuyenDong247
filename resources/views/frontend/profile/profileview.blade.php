@extends('frontend.layouts.app')

@section('title', 'Hồ sơ cá nhân - ' . auth()->user()->name)

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card article-card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-circle me-2"></i>Hồ sơ cá nhân
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li><i class="fas fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Thông tin cá nhân -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-info-circle me-2"></i>Thông tin tài khoản
                                    </h5>
                                    <form method="POST" action="{{ route('profile.update') }}">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   name="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Quyền</label>
                                            <input type="text" class="form-control" 
                                                   value="{{ $user->ten_quyen ?? 'User' }}" readonly>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Ngày tham gia</label>
                                            <input type="text" class="form-control" 
                                                   value="{{ $user->created_at->format('d/m/Y H:i') }}" readonly>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save me-2"></i>Cập nhật thông tin
                                        </button>
                                        <div class="mt-3">
                                            <a href="{{ route('profile.change-password') }}" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Thống kê -->
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-chart-bar me-2"></i>Thống kê
                                    </h5>
                                    
                                    <div class="text-center mb-4">
                                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-user fa-2x"></i>
                                        </div>
                                        <h4>{{ $user->name }}</h4>
                                        <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'success' }}">
                                            {{ $user->ten_quyen ?? 'User' }}
                                        </span>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-6 mb-3">
                                            <div class="p-3 bg-white rounded">
                                                <h5 class="text-primary mb-1">{{ $binhluans->total() }}</h5>
                                                <small class="text-muted">Bình luận</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="p-3 bg-white rounded">
                                                <h5 class="text-success mb-1">
                                                    {{ $user->binhluan()->where('duyet', true)->count() }}
                                                </h5>
                                                <small class="text-muted">Đã duyệt</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Thông tin bổ sung -->
                                    <div class="mt-3">
                                        <div class="p-3 bg-white rounded">
                                            <small class="text-muted d-block">
                                                <i class="fas fa-envelope me-2"></i>{{ $user->email }}
                                            </small>
                                            <small class="text-muted d-block mt-2">
                                                <i class="fas fa-user-tag me-2"></i>{{ $user->ten_quyen ?? 'User' }}
                                            </small>
                                            <small class="text-muted d-block mt-2">
                                                <i class="fas fa-calendar me-2"></i>Tham gia: {{ $user->created_at->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lịch sử bình luận -->
                    <div class="mt-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-comments me-2"></i>Lịch sử bình luận
                                </h5>
                                
                                @if($binhluans->count() > 0)
                                    <div class="list-group">
                                        @foreach($binhluans as $binhluan)
                                        <div class="list-group-item">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">
                                                    <a href="{{ route('baiviet', $binhluan->baiviet->slug) }}" class="text-decoration-none">
                                                        {{ $binhluan->baiviet->tieude }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">{{ $binhluan->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-1">{{ $binhluan->noidung }}</p>
                                            <span class="badge bg-{{ $binhluan->duyet ? 'success' : 'warning' }}">
                                                {{ $binhluan->duyet ? 'Đã duyệt' : 'Chờ duyệt' }}
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                    
                                    <div class="mt-3">
                                        {{ $binhluans->links() }}
                                    </div>
                                @else
                                    <p class="text-muted text-center">Bạn chưa có bình luận nào.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection