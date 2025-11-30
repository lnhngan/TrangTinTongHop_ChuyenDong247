<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'quyen', // Thêm trường quyen vào fillable
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'quyen' => 'integer', // Thêm cast cho trường quyen
        ];
    }

    /**
     * Kiểm tra xem user có phải là admin không
     */
    public function isAdmin(): bool
    {
        return $this->quyen === 0; // 0 = admin, 1 = user
    }

    /**
     * Kiểm tra xem user có phải là user thường không
     */
    public function isUser(): bool
    {
        return $this->quyen === 1;
    }

    /**
     * Lấy tên quyền dạng text
     */
    public function getTenQuyenAttribute(): string
    {
        return $this->isAdmin() ? 'Admin' : 'User';
    }

    /**
     * Relationship với bình luận
     */
    public function binhluan()
    {
        return $this->hasMany(Binhluan::class);
    }

    /**
     * Relationship với bài viết
     */
    public function baiviet()
    {
        return $this->hasMany(Baiviet::class);
    }
}