<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Binhluan extends Model
{
    use HasFactory;

    protected $table = 'binhluan';
    protected $fillable = ['noidung', 'user_id', 'baiviet_id', 'duyet'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function baiviet()
    {
        return $this->belongsTo(Baiviet::class, 'baiviet_id');
    }
}