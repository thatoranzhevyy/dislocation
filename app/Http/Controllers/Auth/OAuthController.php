<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class OAuthController extends Controller
{
  public function redirectToGoogle()
  {
    return Socialite::driver('google')->redirect();
  }

  public function handleGoogleCallback()
  {
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::where('email', $googleUser->getEmail())->first();

    if ($user) {
      if ($user->avatar !== $googleUser->getAvatar()) {
        $user->avatar = $googleUser->getAvatar();
        $user->save();
      }
    } else {
      $user = User::create([
        'name' => $googleUser->getName(),
        'email' => $googleUser->getEmail(),
        'google_id' => $googleUser->getId(),
        'avatar' => $googleUser->getAvatar(),
        'email_verified_at' => now(),
        'password' => bcrypt(Str::random(16)),
        'role' => 'user',
      ]);
    }

    Auth::login($user);

    return redirect()->route('dashboard');
  }

  public function logout()
  {
    Auth::logout();
    return redirect()->route('/');
  }
}
