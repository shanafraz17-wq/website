<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('view-articles', function (User $user) {
            return $user->role->permissions()->where('slug', 'view-articles')->exists();
        });

        Gate::define('create-articles', function (User $user) {
            return $user->role->permissions()->where('slug', 'create-articles')->exists();
        });

        Gate::define('edit-articles', function (User $user, Article $article) {
            if ($user->role->permissions()->where('slug', 'edit-articles')->exists()) {
                // Super Admin and Chief Editor can edit any article
                if (in_array($user->role->name, ['Super Admin', 'Chief Editor'])) {
                    return true;
                }
                // Editors can edit articles that are 'in-review' or their own
                if ($user->role->name === 'Editor') {
                    return $article->status === 'in-review' || $article->user_id === $user->id;
                }
                // Reporters can only edit their own drafts
                if ($user->role->name === 'Reporter') {
                    return $article->user_id === $user->id && $article->status === 'draft';
                }
            }
            return false;
        });

        Gate::define('delete-articles', function (User $user) {
            return $user->role->permissions()->where('slug', 'delete-articles')->exists();
        });

        Gate::define('publish-articles', function (User $user) {
            return $user->role->permissions()->where('slug', 'publish-articles')->exists();
        });
    }
}