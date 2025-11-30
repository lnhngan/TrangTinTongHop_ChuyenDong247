<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Định nghĩa Gate cho admin
        Gate::define('admin', function ($user) {
            return $user->isAdmin();
        });

        // Định nghĩa Gate cho quản lý bài viết
        Gate::define('manage-posts', function ($user) {
            return $user->isAdmin();
        });

        // Định nghĩa Gate cho quản lý danh mục
        Gate::define('manage-categories', function ($user) {
            return $user->isAdmin();
        });

        // Định nghĩa Gate cho quản lý bình luận
        Gate::define('manage-comments', function ($user) {
            return $user->isAdmin();
        });

        // Định nghĩa Gate cho quản lý quảng cáo
        Gate::define('manage-ads', function ($user) {
            return $user->isAdmin();
        });

        // Định nghĩa Gate cho quản lý users
        Gate::define('manage-users', function ($user) {
            return $user->isAdmin();
        });
    }
}