<?php

namespace App\Providers;

use App\Models\Recipe;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        Gate::define('process-recipe', function (User $user, Recipe $recipe) {
            return $user->roles->first(fn(Role $role) => in_array('recipes:process', $role->permissions)) !== null &&
                $recipe->status == Recipe::NOT_PROCESSED;
        });
        Gate::define('print-recipe', function (User $user, Recipe $recipe) {
            return $user->roles->first(fn(Role $role) => in_array('recipes:process', $role->permissions)) !== null &&
                $recipe->status == Recipe::PROCESSED;
        });
    }
}
