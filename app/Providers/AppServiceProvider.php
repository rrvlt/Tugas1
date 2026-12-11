<?php
namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        Gate::define('view-academics', fn (User $user) => $user->is_active && in_array($user->role, User::ROLES, true));
        Gate::define('manage-academics', fn (User $user) => $user->is_active && in_array($user->role, ['admin','operator'], true));
        Gate::define('manage-users', fn (User $user) => $user->is_active && $user->role === 'admin');
    }
}
