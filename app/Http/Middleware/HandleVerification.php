<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HandleVerification
{
  public function handle(Request $request, Closure $next)
  {
    if (is_null(Auth::user()->verified_at)) {
      return redirect()->route('verification');
    }
    return $next($request);
  }
}
