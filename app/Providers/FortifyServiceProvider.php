<?php

namespace App\Providers;

use Laravel\Fortify\Contracts\LoginViewResponse;
use App\Http\Responses\LoginViewResponse as CustomLoginViewResponse;
use Illuminate\Support\ServiceProvider;

class FortifyServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    $this->app->singleton(LoginViewResponse::class, CustomLoginViewResponse::class);
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {

  }
}
