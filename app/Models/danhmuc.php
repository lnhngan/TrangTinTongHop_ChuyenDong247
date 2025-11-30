<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Danhmuc extends Model
{
    use HasFactory;

    protected $table = 'danhmuc';
    protected $fillable = ['tendanhmuc', 'slug', 'mota', 'trangthai'];

    public function baiviet()
    {
        return $this->hasMany(Baiviet::class, 'danhmuc_id');
    }
}