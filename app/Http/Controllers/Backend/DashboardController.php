<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Baiviet;
use App\Models\Danhmuc;
use App\Models\Binhluan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $tongBaiViet = Baiviet::count();
        $tongDanhMuc = Danhmuc::count();
        $tongBinhLuan = Binhluan::count();
        $tongUser = User::count();

        return view('backend.dashboard', compact(
            'tongBaiViet',
            'tongDanhMuc', 
            'tongBinhLuan',
            'tongUser'
        ));
    }
}