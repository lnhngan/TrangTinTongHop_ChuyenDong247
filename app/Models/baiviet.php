<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baiviet extends Model
{
    use HasFactory;

    protected $table = 'baiviet';
    protected $fillable = ['tieude', 'slug', 'tomtat', 'noidung', 'hinhanh', 'trangthai', 'danhmuc_id', 'user_id', 'luotxem'];

    public function danhmuc()
    {
        return $this->belongsTo(Danhmuc::class, 'danhmuc_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function binhluan()
    {
        return $this->hasMany(Binhluan::class, 'baiviet_id');
    }
}