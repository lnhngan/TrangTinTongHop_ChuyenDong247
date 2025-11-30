<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\DanhmucController;
use App\Http\Controllers\Backend\BaivietController;
use App\Http\Controllers\Backend\BinhluanController;
use App\Http\Controllers\Backend\QuangcaoController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserProfileController;
use App\Http\Middleware\CheckAdmin;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/danh-muc/{slug}', [HomeController::class, 'danhmuc'])->name('danhmuc');
Route::get('/bai-viet/{slug}', [HomeController::class, 'baiviet'])->name('baiviet');
Route::get('/tim-kiem', [HomeController::class, 'search'])->name('search');

// Auth Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);
    
    if (Auth::attempt($credentials, request()->has('remember'))) {
        request()->session()->regenerate();
        
        // Redirect theo quyền
        if (Auth::user()->isAdmin()) {
            return redirect()->intended('/admin/dashboard');
        } else {
            return redirect()->intended('/');
        }
    }
    
    return back()->withErrors([
        'email' => 'Thông tin đăng nhập không chính xác.',
    ]);
});

// Đăng ký routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Bình luận frontend
Route::post('/bai-viet/{id}/binh-luan', [HomeController::class, 'postComment'])->name('binhluan.post');

// Backend Routes - Yêu cầu đăng nhập và quyền admin
Route::prefix('admin')->middleware(['auth', CheckAdmin::class])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Resource Routes
    Route::resource('danhmuc', DanhmucController::class);
    Route::resource('baiviet', BaivietController::class);
    Route::resource('binhluan', BinhluanController::class);
    Route::resource('quangcao', QuangcaoController::class);
    Route::resource('user', UserController::class)->names([
        'index' => 'user.index',
        'create' => 'user.create',
        'store' => 'user.store',
        'show' => 'user.show',
        'edit' => 'user.edit',
        'update' => 'user.update',
        'destroy' => 'user.destroy'
    ]);
    
    // Bulk actions
    Route::post('/baiviet/bulk-action', [BaivietController::class, 'bulkAction'])->name('baiviet.bulk-action');
    Route::post('/binhluan/bulk-action', [BinhluanController::class, 'bulkAction'])->name('binhluan.bulk-action');
    Route::post('/quangcao/bulk-action', [QuangcaoController::class, 'bulkAction'])->name('quangcao.bulk-action');
    Route::post('/danhmuc/bulk-action', [DanhmucController::class, 'bulkAction'])->name('danhmuc.bulk-action');
    
    // Single actions - SỬA LẠI: THÊM PHƯƠNG THỨC POST
    Route::post('/binhluan/{id}/approve', [BinhluanController::class, 'approve'])->name('binhluan.approve');
});

// Routes cho user thường
Route::middleware('auth')->group(function () {
    // Profile user routes
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');
    
    // Route edit profile nếu cần
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');

     // Route đổi mật khẩu
    Route::get('/profile/change-password', [UserProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::post('/profile/change-password', [UserProfileController::class, 'changePassword'])->name('profile.change-password.submit');
});