<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {

    Gate::define('admin-access', fn($user) => $user->role === 'admin');
    Gate::define('editor-access', fn($user) => in_array($user->role, ['admin', 'editor']));
    Gate::define('view-posts', fn($user) => true);  // All roles can view
    Gate::define('comment-posts', fn($user) => $user->role !== 'guest');  // Logged-in users
    Gate::define('create-posts', fn($user) => in_array($user->role, ['admin', 'editor']));
    Gate::define('edit-posts', fn($user) => in_array($user->role, ['admin', 'editor']));
    Gate::define('archive-posts', fn($user) => in_array($user->role, ['admin', 'editor']));  // Soft delete
    Gate::define('permanent-delete-posts', fn($user) => $user->role === 'admin');
}
}

